<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Parking;
use App\Repository\ParkingRepository;
use Doctrine\Persistence\ManagerRegistry;

final class ParkingController extends AbstractController
{
    #[Route('/parking', name: 'app_inventaire')]
    public function index(): Response
    {
        $htmlpage = '<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Parking Welcome!</title>
    </head>
    <body>
        <h1>Welcome to your Parking Controller</h1>
            
    <p>Bienvenue dans votre espace de parking</p>
    </body>
</html>';
        
        return new Response(
            $htmlpage,
            Response::HTTP_OK,
            array('content-type' => 'text/html')
            );
    }
    
    /**
     * Lists all parking entities.
     */
    #[Route('/parking/list', name: 'parking_list', methods: ['GET'])]
    public function listAction(ParkingRepository $parkingRepository): Response
    {
        $htmlpage = '<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>parking list!</title>
    </head>
    <body>
        <h1>parkings list</h1>
        <p>Here are all your parkings:</p>
        <ul>';
        
        $parkings = $parkingRepository->findAll();
        foreach ($parkings as $parking) {
            $url = $this->generateUrl('parking_show', ['id' => $parking->getId()]);
            // Nom du parking suivi de son id
            $htmlpage .= '<li><a href="' . $url . '">' . htmlspecialchars($parking->getTitle(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' (' . $parking->getId() . ')</a></li>';
        }
        
        $htmlpage .= '</ul>
    </body>
</html>';
        
        return new Response(
            $htmlpage,
            Response::HTTP_OK,
            ['content-type' => 'text/html']
            );
    }
    
    /**
     * Show a parking
     *
     * @param Integer $id (note that the id must be an integer)
     */
    #[Route('/parking/{id}', name: 'parking_show', requirements: ['id' => '\d+'])]
    public function show(ManagerRegistry $doctrine, $id) : Response
    {
        $parkingRepo = $doctrine->getRepository(Parking::class);
        $parking = $parkingRepo->find($id);
        
        if (!$parking) {
            throw $this->createNotFoundException('The parking does not exist');
        }
        
        // $res ne contient que le contenu (pas un document HTML complet),
        // afin de rester compatible avec le wrapper <html><body>... utilisé plus bas.
        $res = '
    <h2>Détails du parking</h2>
    <dl>
      <dt>ID</dt><dd>' . $parking->getId() . '</dd>
      <dt>Nom</dt><dd>' . htmlspecialchars($parking->getTitle(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</dd>
    </dl>
          
    <p>
       
        
        <a href="' . $this->generateUrl('parking_list') . '">Back</a>
        
    </p>
        ';
        
        return new Response('<html><body>'. $res . '</body></html>');
    }
}
