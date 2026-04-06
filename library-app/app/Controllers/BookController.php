<?php

namespace App\Controllers;

use App\Services\LibraryService;

class BookController extends BaseController
{
    protected LibraryService $library;

    public function __construct()
    {
        $this->library = new LibraryService();
    }

    // 📚 LIST BOOKS
    public function index()
    {
        $search = $this->request->getGet('search');

        $params = $search ? ['search' => $search] : [];

        $result = $this->library->getBooks($params);

        return view('books/index', [
            'books' => $result['data'] ?? [],
            'error' => $result['error'] ?? null,
        ]);
    }

    // 📖 DETAIL
    public function detail($id)
    {
        $result = $this->library->getBook($id);

        return view('books/detail', [
            'book'  => $result['data'] ?? null,
            'error' => $result['error'] ?? null,
        ]);
    }
}
