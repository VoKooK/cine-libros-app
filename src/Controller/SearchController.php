<?php

namespace App\Controller;

use App\Repository\LibraryItemRepository;
use App\Service\BookApiService;
use App\Service\MovieApiService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SearchController extends AbstractController
{
    #[Route('/search', name: 'app_search')]
    public function index(
        Request $request,
        BookApiService $bookService,
        MovieApiService $movieService,
        LibraryItemRepository $repository
    ): Response {
        $query = $request->query->get('q', '');
        $type = $request->query->get('type', 'all');

        $movies = [];
        $books = [];

        if (!empty($query)) {
            if ($type === 'all' || $type === 'movie') {
                $movies = $movieService->search($query);
            }
            if ($type === 'all' || $type === 'book') {
                $books = $bookService->search($query);
            }
        }

        // Get saved item apiIds to avoid showing the "Add" button for already saved items
        $savedApiIds = [];
        try {
            $savedItems = $repository->findAll();
            foreach ($savedItems as $item) {
                $savedApiIds[$item->getApiId()] = $item->getId();
            }
        } catch (\Exception $e) {
            // DB not yet created, ignore
        }

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'type' => $type,
            'movies' => $movies,
            'books' => $books,
            'saved_api_ids' => $savedApiIds,
        ]);
    }
}
