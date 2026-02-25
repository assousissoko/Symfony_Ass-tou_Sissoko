<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\Achat;
use App\Repository\ProduitRepository;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeController extends AbstractController
{
    #[Route('/commande', name: 'faire_commande')]
    public function faireCommande(
        Request $request,
        ProduitRepository $produitRepo,
        EntityManagerInterface $em
    ): Response {

        if ($request->isMethod('POST')) {

            $produit = $produitRepo->find($request->request->get('produit'));
            $quantite = $request->request->get('quantite');

            $commande = new Commande();

            $achat = new Achat();
            $achat->setProduit($produit);
            $achat->setQuantite($quantite);

            $commande->addAchat($achat);

            $em->persist($commande);
            $em->flush();

            return $this->redirectToRoute('liste_commandes');
        }

        return $this->render('commande/form.html.twig', [
            'produits' => $produitRepo->findAll()
        ]);
    }

    #[Route('/commandes', name: 'liste_commandes')]
    public function liste(CommandeRepository $repo): Response
    {
        return $this->render('commande/liste.html.twig', [
            'commandes' => $repo->findAll()
        ]);
    }
}