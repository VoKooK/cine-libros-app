<?php

namespace App\Controller;

use App\Repository\LibraryItemRepository;
use App\Service\BookApiService;
use App\Service\MovieApiService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        LibraryItemRepository $repository,
        BookApiService $bookService,
        MovieApiService $movieService
    ): Response {
        // Statistics
        $totalItems = $repository->count([]);
        $totalMovies = $repository->count(['type' => 'movie']);
        $totalBooks = $repository->count(['type' => 'book']);
        
        $completed = $repository->count(['status' => 'completed']);
        $inProgress = $repository->count(['status' => 'in_progress']);
        $toWatchRead = $repository->count(['status' => 'to_watch_read']);

        // Recent items saved in local library
        $recentSaved = [];
        try {
            $recentSaved = $repository->findBy([], ['createdAt' => 'DESC'], 4);
        } catch (\Exception $e) {
            // If DB table isn't created yet, handle gracefully
        }

        // Fetch some default featured items to showcase on landing
        $featuredMovies = array_slice($movieService->search('Inception'), 0, 3);
        $featuredBooks = array_slice($bookService->search('Chronicles of Narnia'), 0, 3);

        return $this->render('home/index.html.twig', [
            'total_items' => $totalItems,
            'total_movies' => $totalMovies,
            'total_books' => $totalBooks,
            'completed_count' => $completed,
            'in_progress_count' => $inProgress,
            'to_watch_read_count' => $toWatchRead,
            'recent_saved' => $recentSaved,
            'featured_movies' => $featuredMovies,
            'featured_books' => $featuredBooks,
        ]);
    }
}
