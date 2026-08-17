<?php

namespace App\Controller;

use App\Entity\Piloto;
use App\Form\PilotoType;
use App\Repository\PilotoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/piloto')]
final class PilotoController extends AbstractController
{
    // LISTAR | Público. Sem IsGranted. Qualquer anónimo vê.
    #[Route('/', name: 'app_piloto_index', methods: ['GET'])]
    public function index(PilotoRepository $pilotoRepository): Response
    {
        return $this->render('piloto/index.html.twig', [
            'pilotos' => $pilotoRepository->findAll(),
        ]);
    }

    // CRIAR | Protegido. Injeta o Request e EntityManager.
    #[Route('/new', name: 'app_piloto_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $piloto = new Piloto();
        $form = $this->createForm(PilotoType::class, $piloto);
        $form->handleRequest($request);

        // handleRequest faz autobinding
        if ($form->isSubmitted() && $form->isValid()) {
            // Upload: foto vem como UploadedFile (mapped=false no Form).
            $this->processarUploadFoto($form, $piloto);

            $em->persist($piloto); // Agenda INSERT
            $em->flush();          // Executa SQL

            $this->addFlash('success', 'Piloto criado com sucesso!');
            return $this->redirectToRoute('app_piloto_index');
        }

        return $this->render('piloto/new.html.twig', [
            'piloto' => $piloto,
            'form' => $form,
        ]);
    }

    // VER | Público. ParamConverter injeta Piloto pelo {id} da rota.
    #[Route('/{id}', name: 'app_piloto_show', methods: ['GET'])]
    public function show(Piloto $piloto): Response
    {
        return $this->render('piloto/show.html.twig', [
            'piloto' => $piloto,
        ]);
    }

    // EDITAR | Protegido. Entidade já é "managed" -> só flush(), sem persist().
    #[Route('/{id}/edit', name: 'app_piloto_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Piloto $piloto, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PilotoType::class, $piloto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // true : apaga foto antiga do disco antes de mover a nova
            $this->processarUploadFoto($form, $piloto, true);

            // Doctrine deteta alterações em entidades managed.
            $em->flush(); // Gerar UPDATE

            $this->addFlash('success', 'Piloto atualizado com sucesso!');
            return $this->redirectToRoute('app_piloto_index');
        }

        return $this->render('piloto/edit.html.twig', [
            'piloto' => $piloto,
            'form' => $form,
        ]);
    }

    // APAGAR | Protegido + CSRF.
    #[Route('/{id}', name: 'app_piloto_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Piloto $piloto, EntityManagerInterface $em): Response
    {
        // Valida CSRF: token específico por ID, para confirmar ou proteger a eliminação
        if ($this->isCsrfTokenValid('delete'.$piloto->getId(), $request->request->get('_token'))) {
            // Apaga a foto, se existir
            if ($piloto->getFoto()) {
                $path = $this->getParameter('kernel.project_dir')
                    . '/public/uploads/pilotos/' . $piloto->getFoto();
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $em->remove($piloto); // Agenda DELETE
            $em->flush();

            $this->addFlash('success', 'Piloto apagado com sucesso!');
        }

        return $this->redirectToRoute('app_piloto_index');
    }

    // Helper privado | Reutiliza lógica de upload entre new() e edit().
    // Guarda somente o nome na Entity
    private function processarUploadFoto($form, Piloto $piloto, bool $isEdicao = false): void
    {
        $fotoFile = $form->get('foto')->getData(); // null se não vier ficheiro

        if ($fotoFile) {
            // Limpar foto antiga do disco para não deixar lixo
            if ($isEdicao && $piloto->getFoto()) {
                $oldPath = $this->getParameter('kernel.project_dir')
                    . '/public/uploads/pilotos/' . $piloto->getFoto();
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Gerar nome único e mover o ficheiro
            $newFilename = uniqid() . '.' . $fotoFile->guessExtension();
            $fotoFile->move(
                $this->getParameter('kernel.project_dir') . '/public/uploads/pilotos',
                $newFilename
            );

            // Gravar apenas referência (string) na Entity
            $piloto->setFoto($newFilename);
        }
    }
}