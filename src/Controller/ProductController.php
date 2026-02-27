<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\User;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    /**
     * Mostra el llistat públic de productes ordenats per data de creació (descendent).
     */
    #[Route('/product', name: 'app_product_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $productRepository->findLatest(),
            'title' => 'Catàleg de productes',
            'show_actions' => false,
            'show_new_button' => false,
            'empty_message' => 'Encara no hi ha productes publicats.',
        ]);
    }

    /**
     * Llista només els productes de l'usuari autenticat reutilitzant la vista index.
     */
    #[Route('/product/my/products', name: 'app_my_products', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function myProducts(ProductRepository $productRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('product/index.html.twig', [
            'products' => $productRepository->findByOwner($user),
            'title' => 'Els meus productes',
            'show_actions' => true,
            'show_new_button' => true,
            'empty_message' => 'Encara no has publicat cap producte.',
        ]);
    }

    #[Route('/product/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var User $owner */
            $owner = $this->getUser();
            $product->setOwner($owner);
            $product->setCreatedAt(new \DateTimeImmutable());

            if (!$product->getImage()) {
                $seed = uniqid('p', true);
                $product->setImage(sprintf('https://picsum.photos/seed/%s/900/600', $seed));
            }

            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Producte creat correctament.');

            return $this->redirectToRoute('app_product_show', ['id' => $product->getId()]);
        }

        return $this->render('product/new.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/product/{id}/edit', name: 'app_product_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if ($product->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('No pots editar aquest producte.');
        }

        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$product->getImage()) {
                $seed = uniqid('p', true);
                $product->setImage(sprintf('https://picsum.photos/seed/%s/900/600', $seed));
            }

            $entityManager->flush();

            $this->addFlash('success', 'Producte actualitzat correctament.');

            return $this->redirectToRoute('app_product_show', ['id' => $product->getId()]);
        }

        return $this->render('product/edit.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if ($product->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('No pots esborrar aquest producte.');
        }

        if (!$this->isCsrfTokenValid('delete'.$product->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invàlid. Torna-ho a provar.');

            return $this->redirectToRoute('app_product_show', ['id' => $product->getId()]);
        }

        $entityManager->remove($product);
        $entityManager->flush();

        $this->addFlash('warning', 'Producte esborrat correctament.');

        return $this->redirectToRoute('app_product_index');
    }

    #[Route('/product/{id}', name: 'app_product_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}
