<?php

namespace App\Controller;

use App\Entity\LibraryItem;
use App\Repository\LibraryItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LibraryController extends AbstractController
{
    #[Route('/library', name: 'app_library')]
    public function index(Request $request, LibraryItemRepository $repository): Response
    {
        $status = $request->query->get('status', 'all');
        $type = $request->query->get('type', 'all');

        $criteria = [];
        if ($status !== 'all') {
            $criteria['status'] = $status;
        }
        if ($type !== 'all') {
            $criteria['type'] = $type;
        }

        $items = [];
        try {
            $items = $repository->findBy($criteria, ['createdAt' => 'DESC']);
        } catch (\Exception $e) {
            // DB not yet created, ignore
        }

        return $this->render('library/index.html.twig', [
            'items' => $items,
            'current_status' => $status,
            'current_type' => $type,
        ]);
    }

    #[Route('/library/add', name: 'app_library_add', methods: ['POST'])]
    public function add(Request $request, LibraryItemRepository $repository, EntityManagerInterface $em): Response
    {
        $apiId = $request->request->get('apiId');
        $type = $request->request->get('type');
        $title = $request->request->get('title');
        $description = $request->request->get('description');
        $imageUrl = $request->request->get('imageUrl');

        if (!$apiId || !$type || !$title) {
            $this->addFlash('error', 'Faltan datos obligatorios para guardar el elemento.');
            return $this->redirectToRoute('app_search');
        }

        // Check if already exists
        $existing = $repository->findOneBy(['apiId' => $apiId, 'type' => $type]);
        if ($existing) {
            $this->addFlash('info', "«{$title}» ya está en tu biblioteca.");
            return $this->redirectToRoute('app_library');
        }

        $item = new LibraryItem();
        $item->setApiId($apiId)
             ->setType($type)
             ->setTitle($title)
             ->setDescription($description)
             ->setImageUrl($imageUrl)
             ->setStatus('to_watch_read'); // Default status

        $repository->save($item, true);

        $this->addFlash('success', "«{$title}» se ha guardado en tu biblioteca.");
        return $this->redirectToRoute('app_library');
    }

    #[Route('/library/edit/{id}', name: 'app_library_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, LibraryItemRepository $repository, EntityManagerInterface $em): Response
    {
        $item = $repository->find($id);

        if (!$item) {
            throw $this->createNotFoundException('Elemento no encontrado en la biblioteca.');
        }

        if ($request->isMethod('POST')) {
            $status = $request->request->get('status', 'to_watch_read');
            $rating = $request->request->get('rating');
            $notes = $request->request->get('notes');

            $item->setStatus($status);
            $item->setRating($rating !== '' ? (int)$rating : null);
            $item->setNotes($notes);

            $em->flush();

            $this->addFlash('success', "«{$item->getTitle()}» actualizado correctamente.");
            return $this->redirectToRoute('app_library');
        }

        return $this->render('library/edit.html.twig', [
            'item' => $item,
        ]);
    }

    #[Route('/library/remove/{id}', name: 'app_library_remove', methods: ['POST', 'GET'])]
    public function remove(int $id, LibraryItemRepository $repository): Response
    {
        $item = $repository->find($id);

        if ($item) {
            $title = $item->getTitle();
            $repository->remove($item, true);
            $this->addFlash('success', "«{$title}» ha sido eliminado de tu biblioteca.");
        } else {
            $this->addFlash('error', 'El elemento no existe.');
        }

        return $this->redirectToRoute('app_library');
    }
}
