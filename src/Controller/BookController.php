<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/book')]
final class BookController extends AbstractController
{
    // 📘 Afficher tous les livres
    #[Route('/', name: 'book_index')]
    public function index(BookRepository $bookRepo): Response
    {
        $books = $bookRepo->findAll();
        $nbrBooksDQL = $bookRepo->getNbrBooksDQL();
        $nbrBooksQB = $bookRepo->getNbrBooksQB();

        return $this->render('book/index.html.twig', [
            'books' => $books,
            'nbrBooksDQL' => $nbrBooksDQL,
            'nbrBooksQB' => $nbrBooksQB,
        ]);
    }

    // ➕ Ajouter un livre
    #[Route('/add', name: 'book_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($book);
            $em->flush();

            return $this->redirectToRoute('book_index');
        }

        return $this->render('book/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // ✏️ Modifier un livre
    #[Route('/update/{id}', name: 'book_update')]
    public function update(Book $book, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('book_index');
        }

        return $this->render('book/update.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // 🗑 Supprimer un livre
    #[Route('/delete/{id}', name: 'book_delete')]
    public function delete(Book $book, EntityManagerInterface $em): Response
    {
        $em->remove($book);
        $em->flush();
        return $this->redirectToRoute('book_index');
    }

    // 📚 Afficher les livres d’un auteur (utilise getBooksByAuthor)
    #[Route('/author/{id}', name: 'book_by_author')]
    public function booksByAuthor(BookRepository $bookRepo, $id): Response
    {
        $booksDQL = $bookRepo->getBooksByAuthorDQL($id);
        $booksQB = $bookRepo->getBooksByAuthorQB($id);

        return $this->render('book/books_by_author.html.twig', [
            'booksDQL' => $booksDQL,
            'booksQB' => $booksQB,
        ]);
    }
}
