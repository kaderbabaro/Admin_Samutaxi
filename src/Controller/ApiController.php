<?php


namespace App\Controller;

use App\Entity\Abonnement;
use App\Repository\AbonnementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

use App\Entity\Course;
use App\Repository\CourseRepository;
use App\Entity\Paiement;
use App\Repository\PaiementRepository;
use App\Entity\PartenaireTiers;
use App\Repository\PartenaireTiersRepository;
use App\Entity\Tarif;
use App\Repository\TarifRepository;
use App\Entity\User;
use App\Entity\Vehicule;
use App\Repository\UserRepository;
use App\Repository\VehiculeRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class ApiController extends AbstractController
{
    private $entityManager;
    private $abonnementRepository;
    private $validator;
    private $courseRepository;
    private $paiementRepository;
    private $partenaireTiersRepository;
    private $tarifRepository;
    private $vehiculeRepository;
    private UserRepository $userRepository;
    private UserPasswordHasherInterface $passwordEncoder;
    private SerializerInterface $serializer;

    public function __construct(UserRepository $userRepository,
    UserPasswordHasherInterface $passwordEncoder,
    SerializerInterface $serializer, 
    VehiculeRepository $vehiculeRepository,
     TarifRepository $tarifRepository,
      PartenaireTiersRepository $partenaireTiersRepository, 
      PaiementRepository $paiementRepository, 
      EntityManagerInterface $entityManager,
       AbonnementRepository $abonnementRepository, 
       ValidatorInterface $validator, 
       CourseRepository $courseRepository)
    {
        $this->entityManager = $entityManager;
        $this->abonnementRepository = $abonnementRepository;
        $this->validator = $validator;
        $this->courseRepository = $courseRepository;
        $this->paiementRepository = $paiementRepository;
        $this->partenaireTiersRepository = $partenaireTiersRepository;
        $this->tarifRepository = $tarifRepository;
        $this->vehiculeRepository = $vehiculeRepository;
        $this->userRepository = $userRepository;
        $this->passwordEncoder = $passwordEncoder;
        $this->serializer = $serializer;
    }

//Vehicules
   
    #[Route('/api/vehicules', name: 'vehicules_index', methods: ['GET'])]
    public function ListeVehicules(): JsonResponse
    {
        $vehicules = $this->vehiculeRepository->findAll();
        $data = [];

        foreach ($vehicules as $vehicule) {
            $data[] = $this->serializeVehicule($vehicule);
        }

        return new JsonResponse($data);
    }

    #[Route('/api/vehicules/{id}', name: 'vehicules_show', methods: ['GET'])]
    public function DetailsVehicules(int $id): JsonResponse
    {
        $vehicule = $this->vehiculeRepository->find($id);

        if (!$vehicule) {
            return new JsonResponse(['error' => 'Vehicule not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse($this->serializeVehicule($vehicule));
    }


    #[Route('/api/vehicules', name: 'vehicules_create', methods: ['POST'])]
    public function CreerVehicules(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);
        $vehicule = new Vehicule();
        $vehicule->setMatricule($requestData['matricules'] ?? null);
        $vehicule->setModeleMarque($requestData['modele_marque'] ?? null);
        $vehicule->setCapacité($requestData['capacite'] ?? null);
        $vehicule->setCouleur($requestData['couleur'] ?? null);
        $vehicule->setNumeroChassis($requestData['numero_chassis'] ?? null);
        $vehicule->setEtat($requestData['etat'] ?? null);
        $vehicule->setNumeroPortiere($requestData['numero_portiere'] ?? null);

        if (!$vehicule) {
            return new JsonResponse(['error' => 'Vehicule not registred'], Response::HTTP_BAD_REQUEST);
        }
      
        $this->entityManager->persist($vehicule);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Vehicule created successfully'], Response::HTTP_CREATED);
    }

      #[Route('/api/vehicules/{id}', name: 'vehicules_update', methods: ['PUT'])]
      public function MiseAjourVehicules(int $id, Request $request): JsonResponse
      {
        $vehicule = $this->vehiculeRepository->find($id);

        if (!$vehicule) {
            return new JsonResponse(['error' => 'Vehicule not found'], Response::HTTP_NOT_FOUND);
        }

        $requestData = json_decode($request->getContent(), true);
        $vehicule->setMatricule($requestData['matricule'] ?? $vehicule->getMatricule());
        $vehicule->setModeleMarque($requestData['modele_marque'] ?? $vehicule->getModeleMarque());
        $vehicule->setCapacité($requestData['capacite'] ?? $vehicule->getCapacité());
        $vehicule->setCouleur($requestData['couleur'] ?? $vehicule->getCouleur());
        $vehicule->setNumeroChassis($requestData['numero_chassis'] ?? $vehicule->getNumeroChassis());
        $vehicule->setEtat($requestData['etat'] ?? $vehicule->getEtat());
        $vehicule->setNumeroPortiere($requestData['numero_portiere'] ?? $vehicule->getNumeroPortiere());

        if (!$vehicule) {
            return new JsonResponse(['error' => 'Vehicule non enregistrer'], Response::HTTP_REQUESTED_RANGE_NOT_SATISFIABLE);
        }

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Vehicule updated successfully'], Response::HTTP_OK);
    }

    #[Route('/api/vehicules/{id}', name: 'vehicules_delete', methods: ['DELETE'])]
    public function SupprimerVehicules(int $id): JsonResponse
    {
        $vehicule = $this->vehiculeRepository->find($id);

        if (!$vehicule) {
            return new JsonResponse(['error' => 'Vehicule not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($vehicule);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Vehicule deleted successfully'], Response::HTTP_OK);
    }

    private function serializeVehicule(Vehicule $vehicule): array
    {
        return [
            'id' => $vehicule->getId(),
            'matricule' => $vehicule->getMatricule(),
            'modele_marque' => $vehicule->getModeleMarque(),
            'capacite' => $vehicule->getCapacité(),
            'couleur' => $vehicule->getCouleur(),
            'numero_chassis' => $vehicule->getNumeroChassis(),
            'etat' => $vehicule->getEtat(),
            'numero_portiere' => $vehicule->getNumeroPortiere(),
       
        ];
    }

    //users

    #[Route('/api/users', name: 'api_users_index', methods: ['GET'])]
    public function ListeUtilisateurs(): Response
    {
        $users = $this->entityManager->getRepository(User::class)->findAll();
        $data = $this->convertUsersToArray($users);

        return $this->json($data);
    }

    
    #[Route('/api/users/chauffeur', name: 'api_users_chauffeur', methods: ['GET'])]
    public function ListeChauffeur(): Response
    {
        // Récupérer tous les utilisateurs
        $users = $this->entityManager->getRepository(User::class)->findAll();
    
        // Initialiser un tableau pour stocker les chauffeurs
        $chauffeurs = [];
    
        // Parcourir tous les utilisateurs
        foreach ($users as $user) {
            // Vérifier si le type de compte est "Chauffeur"
            if ($user->getTypedecompte() === 'Chauffeur') {
                // Convertir l'utilisateur en tableau et l'ajouter à la liste des chauffeurs
                $chauffeurs[] = $this->convertUserToArray($user);
            }
        }
    
        // Retourner la liste des chauffeurs en format JSON
        return $this->json($chauffeurs);
    }    

    #[Route('/api/users/{id}', name: 'api_users_show', methods: ['GET'])]
    public function DetailsUtilisateurs(int $id): Response
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $data = $this->convertUserToArray($user);

        return $this->json($data);
    }


    #[Route('/api/client', name: 'api_user_create', methods: ['POST'])]
    public function Creerclient(Request $request): Response
    {
        $client = new User();

        $client->setTypedecompte('Client');

        $client->setDateCreation(new \DateTime());

        $client->setStatut('Actif'); 
    
        $jsonData = $request->getContent();
        $data = json_decode($jsonData, true);
    
        $user = $this->convertArrayToUser($data, $client);
    
        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            return new JsonResponse($errors, Response::HTTP_BAD_REQUEST);
        }
    
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    
        return new JsonResponse(['id' => $user->getId()], Response::HTTP_CREATED);
    }

    #[Route('/api/user', name: 'api_users_create', methods: ['POST'])]
    public function Creerchauffeur(Request $request): Response
    {
    $chauffeur = new User();

    $chauffeur->setTypedecompte('Chauffeur');

    $chauffeur->setDateCreation(new \DateTime());

    $chauffeur->setStatut('Actif'); 

    $jsonData = $request->getContent();
    $data = json_decode($jsonData, true);

    $user = $this->convertArrayToUser($data, $chauffeur);

    $errors = $this->validator->validate($user);
    if (count($errors) > 0) {
        return new JsonResponse($errors, Response::HTTP_BAD_REQUEST);
    }

    $this->entityManager->persist($user);
    $this->entityManager->flush();

    return new JsonResponse(['id' => $user->getId()], Response::HTTP_CREATED);
    }

    #[Route('/api/users/{username}', name: 'api_users_update', methods: ['PUT'])]
    public function MiseAjourUtilisateurs(Request $request, string $username): Response
    {
    $user = $this->entityManager->getRepository(User::class)->findOneBy(['Identifiant' => $username]);

    if (!$user) {
        return new Response(null, Response::HTTP_NOT_FOUND);
    }

    $jsonData = $request->getContent();
    $data = json_decode($jsonData, true);

    if (isset($data['longitude']) && isset($data['latitude'])) {
        $user->setLongitude($data['longitude']);
        $user->setLatitude($data['latitude']);
    } else {
        return new Response('Invalid data', Response::HTTP_BAD_REQUEST);
    }

    $errors = $this->validator->validate($user);
    if (count($errors) > 0) {
        return $this->json($errors, Response::HTTP_BAD_REQUEST);
    }

    $this->entityManager->flush();

    return new Response(null, Response::HTTP_NO_CONTENT);
}



    #[Route('/api/users/{id}', name: 'api_users_delete', methods: ['DELETE'])]
    public function SupprimerUtilisateurs(int $id): Response
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($user);
        $this->entityManager->flush();

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function convertUserToArray(User $user): array
    {
        return [
            'id' => $user->getId(),
            'statut' => $user->getStatut(),
            'dateCreation' => $user->getDateCreation()->format('Y-m-d H:i:s'),
            'mail' => $user->getMail(),
            'motdePasse' => $user->getMotdePasse(),
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'genre' => $user->getGenre(),
            'identifiant' => $user->getIdentifiant(),
            'telephone' => $user->getTelephone(),
            'photoprofil' => $user->getPhotoprofil(),
            'typedecompte' => $user->getTypedecompte(),
            'vehicule' => $user->getVehicule(),
            'latitude' => $user->getLatitude(),
            'longitude' => $user->getLongitude(),
            'datedeNaissance' => $user->getDatedeNaissance()->format('Y-m-d'),
            
        ];
    }

    private function convertUsersToArray(array $users): array
    {
        return array_map([$this, 'convertUserToArray'], $users);
    }

    private function convertArrayToUser(array $data): User
    {
        $user = new User();
        $user->setStatut($data['statut']);
        $user->setDateCreation(new \DateTime($data['dateCreation']));
        $user->setMail($data['mail'] ?? null);
        $user->setMotdePasse($data['motdePasse']);
        $user->setNom($data['nom']);
        $user->setPrenom($data['prenom']);
        $user->setGenre($data['genre'] ?? null);
        $user->setIdentifiant($data['identifiant']);
        $user->setTelephone($data['telephone']);
        $user->setPhotoprofil($data['photoprofil'] ?? null);
        $user->setTypedecompte($data['typedecompte']);
        $user->setLongitude($data['longitude']);
        $user->setLatitude($data['latitude']);
        $user->setDatedeNaissance(new \DateTime($data['datedeNaissance']) ?? null);

        return $user;
    }

    private function updateUserFromData(User $user, array $data): User
    {
        if (isset($data['statut'])) {
            $user->setStatut($data['statut']);
        }
        if (isset($data['dateCreation'])) {
            $user->setDateCreation(new \DateTime($data['dateCreation']));
        }
        if (isset($data['mail'])) {
            $user->setMail($data['mail']);
        }
        if (isset($data['motdePasse'])) {
            $user->setMotdePasse($data['motdePasse']);
        }
        if (isset($data['nom'])) {
            $user->setNom($data['nom']);
        }
        if (isset($data['prenom'])) {
            $user->setPrenom($data['prenom']);
        }
        if (isset($data['genre'])) {
            $user->setGenre($data['genre']);
        }
        if (isset($data['identifiant'])) {
            $user->setIdentifiant($data['identifiant']);
        }
        if (isset($data['telephone'])) {
            $user->setTelephone($data['telephone']);
        }
        if (isset($data['photoprofil'])) {
            $user->setPhotoprofil($data['photoprofil']);
        }
        if (isset($data['typedecompte'])) {
            $user->setTypedecompte($data['typedecompte']);
        }
        if (isset($data['datedeNaissance'])) {
            $user->setDatedeNaissance(new \DateTime($data['datedeNaissance']));
        }

        return $user;
    }

    

//AuthController.php

#[Route('/api/userslog/{username}', name: 'api_login_user', methods: ['POST'])]
public function login(Request $request, $username): Response
{
    // Retrieve the user from the database by their identifier
    $user = $this->userRepository->findOneBy(['Identifiant' => $username]);

    // Check if the user exists
    if (!$user) {
        return new Response('User not found', Response::HTTP_NOT_FOUND);
    }

    // Get the password from the request body
    $requestData = json_decode($request->getContent(), true);
    $password = $requestData['password'] ?? '';

    // Verify the password
    if ($user->getMotdePasse() === $password) {
        // Return user information without the password
        return new JsonResponse([
            'id' => $user->getId(),
            'identifiant' => $user->getIdentifiant(),
            'typedecompte' => $user->getTypedecompte() 
        ], Response::HTTP_OK);
    } else {
        // Incorrect password
        return new Response('Invalid credentials', Response::HTTP_UNAUTHORIZED);
    }
}


//Tarifs
#[Route('/api/tarif', name: 'get_tarifs', methods: ['GET'])]
public function getTarifs(): JsonResponse
{
    $tarifs = $this->entityManager->getRepository(Tarif::class)->findAll();
    $data = [];

    foreach ($tarifs as $tarif) {
        $data[] = [
            'id' => $tarif->getId(),
            'typeTarif' => $tarif->getTypeTarif(),
            'distance' => $tarif->getDistance(),
            'prixPlage' => $tarif->getPrixPlage(),
            'description' => $tarif->getDescription()
        ];
    }

    return new JsonResponse($data, Response::HTTP_OK);
}
    
    #[Route('/api/tarifs/{id}', name: 'tarif_show', methods: ['GET'])]
    public function DetailsTarifs(int $id): JsonResponse
    {
        $tarif = $this->tarifRepository->find($id);

        if (!$tarif) {
            return new JsonResponse(['status' => 'Tarif not found'], Response::HTTP_NOT_FOUND);
        }

        $data = [
            'id' => $tarif->getId(),
            'typeTarif' => $tarif->getTypeTarif(),
            'distance' => $tarif->getDistance(),
            'prixPlage' => $tarif->getPrixPlage(),
            'description' => $tarif->getDescription(),
        ];

        return new JsonResponse($data, Response::HTTP_OK);
    }

    #[Route('/api/tarifs/{id}', name: 'tarif_edit', methods: ['PUT'])]
    public function ModifierTarifs(Request $request, int $id): JsonResponse
    {
        $tarif = $this->tarifRepository->find($id);

        if (!$tarif) {
            return new JsonResponse(['status' => 'Tarif not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        $tarif->setTypeTarif($data['typeTarif']);
        $tarif->setDistance($data['distance']);
        $tarif->setPrixPlage($data['prixPlage']);
        $tarif->setDescription($data['description']);

        $this->entityManager->flush();

        return new JsonResponse(['status' => 'Tarif updated!'], Response::HTTP_OK);
    }

    #[Route('/api/tarifs/{id}', name: 'tarif_delete', methods: ['DELETE'])]
    public function SupprimerTarifs(int $id): JsonResponse
    {
        $tarif = $this->tarifRepository->find($id);

        if (!$tarif) {
            return new JsonResponse(['status' => 'Tarif not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($tarif);
        $this->entityManager->flush();

        return new JsonResponse(['status' => 'Tarif deleted!'], Response::HTTP_OK);
    }

    

    //Partenaires

    #[Route('/api/partenaire-tiers', name: 'partenaire_tiers_index', methods: ['GET'])]
    public function ListePartenaireTiers(): JsonResponse
    {
        $partenaires = $this->partenaireTiersRepository->findAll();
        $data = [];

        foreach ($partenaires as $partenaire) {
            $data[] = $this->serializePartenaire($partenaire);
        }

        return new JsonResponse($data);
    }

    #[Route('/api/partenaire-tiers/{id}', name: 'partenaire_tiers_show', methods: ['GET'])]
    public function DetailsPartenaireTiers(int $id): JsonResponse
    {
        $partenaire = $this->partenaireTiersRepository->find($id);

        if (!$partenaire) {
            return new JsonResponse(['error' => 'Partenaire not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse($this->serializePartenaire($partenaire));
    }

    #[Route('/api/partenaire-tiers', name: 'partenaire_tiers_create', methods: ['POST'])]
    public function CreerPartenaireTiers(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        $partenaire = new PartenaireTiers();
        $partenaire->setNom($requestData['nom'] ?? null);
        $partenaire->setService($requestData['service'] ?? null);

        $this->entityManager->persist($partenaire);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Partenaire created successfully'], Response::HTTP_CREATED);
    }

    #[Route('/api/partenaire-tiers/{id}', name: 'partenaire_tiers_update', methods: ['PUT'])]
    public function MisAjourPartenaireTiers(int $id, Request $request): JsonResponse
    {
        $partenaire = $this->partenaireTiersRepository->find($id);

        if (!$partenaire) {
            return new JsonResponse(['error' => 'Partenaire not found'], Response::HTTP_NOT_FOUND);
        }

        $requestData = json_decode($request->getContent(), true);
        $partenaire->setNom($requestData['nom'] ?? $partenaire->getNom());
        $partenaire->setService($requestData['service'] ?? $partenaire->getService());

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Partenaire updated successfully'], Response::HTTP_OK);
    }

    #[Route('/api/partenaire-tiers/{id}', name: 'partenaire_tiers_delete', methods: ['DELETE'])]
    public function SupprimerPartenaireTiers(int $id): JsonResponse
    {
        $partenaire = $this->partenaireTiersRepository->find($id);

        if (!$partenaire) {
            return new JsonResponse(['error' => 'Partenaire not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($partenaire);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Partenaire deleted successfully'], Response::HTTP_OK);
    }

    private function serializePartenaire(PartenaireTiers $partenaire): array
    {
        return [
            'id' => $partenaire->getId(),
            'nom' => $partenaire->getNom(),
            'service' => $partenaire->getService(),
        ];
    }


    
//Paiements

    #[Route('/api/paiements', name: 'paiement_index', methods: ['GET'])]
    public function Listepaiements(): JsonResponse
    {
        $paiements = $this->paiementRepository->findAll();
        $data = [];

        foreach ($paiements as $paiement) {
            $data[] = $this->serializePaiement($paiement);
        }

        return new JsonResponse($data);
    }

    #[Route('/api/paiements/{id}', name: 'paiement_show', methods: ['GET'])]
    public function Detailspaiements(int $id): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse($this->serializePaiement($paiement));
    }

    #[Route('/api/paiements', name: 'paiement_create', methods: ['POST'])]
    public function Creerpaiements(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        $paiement = new Paiement();
        $paiement->setDatePaiement(new \DateTime($requestData['date_paiement']));
        $paiement->setPrixPaiement($requestData['prix_paiement'] ?? null);
        $paiement->setDistance($requestData['distance'] ?? null);
        $paiement->setTypePaiement($requestData['type_paiement'] ?? null);
        // Associez la course et le compte de paiement si nécessaire

        $this->entityManager->persist($paiement);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Paiement created successfully'], Response::HTTP_CREATED);
    }

    #[Route('/api/paiements/{id}', name: 'paiement_update', methods: ['PUT'])]
    public function MiseAjourpaiements(int $id, Request $request): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], Response::HTTP_NOT_FOUND);
        }

        $requestData = json_decode($request->getContent(), true);

        $paiement->setDatePaiement(new \DateTime($requestData['date_paiement'] ?? $paiement->getDatePaiement()->format('Y-m-d H:i:s')));
        $paiement->setPrixPaiement($requestData['prix_paiement'] ?? $paiement->getPrixPaiement());
        $paiement->setDistance($requestData['distance'] ?? $paiement->getDistance());
        $paiement->setTypePaiement($requestData['type_paiement'] ?? $paiement->getTypePaiement());
        // Mettez à jour la course et le compte de paiement si nécessaire

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Paiement updated successfully'], Response::HTTP_OK);
    }

    #[Route('/api/paiements/{id}', name: 'paiement_delete', methods: ['DELETE'])]
    public function Supprimerpaiments(int $id): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($paiement);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Paiement deleted successfully'], Response::HTTP_OK);
    }

    private function serializePaiement(Paiement $paiement): array
    {
        return [
            'id' => $paiement->getId(),
            'date_paiement' => $paiement->getDatePaiement()->format('Y-m-d H:i:s'),
            'prix_paiement' => $paiement->getPrixPaiement(),
            'distance' => $paiement->getDistance(),
            'type_paiement' => $paiement->getTypePaiement(),
            'course_id' => $paiement->getCourse() ? $paiement->getCourse()->getId() : null,
            'comptepaiement_id' => $paiement->getComptepaiement() ? $paiement->getComptepaiement()->getId() : null,
        ];
    }

    //Courses

    #[Route('/api/courses', name: 'course_index', methods: ['GET'])]
    public function ListeCourses(): JsonResponse
    {
        $courses = $this->courseRepository->findAll();
        $data = [];

        foreach ($courses as $course) {
            $data[] = $this->serializeCourse($course);
        }

        return new JsonResponse($data);
    }

    #[Route('/api/courses/{id}', name: 'course_show', methods: ['GET'])]
    public function DetailsCourses(int $id): JsonResponse
    {
        $course = $this->courseRepository->find($id);

        if (!$course) {
            return new JsonResponse(['error' => 'Course not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse($this->serializeCourse($course));
    }

    #[Route('/api/courses', name: 'course_create', methods: ['POST'])]
    public function CreerCourses(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);
    
        $course = new Course();
        $course->setDurée($requestData['duree'] ?? null);
        $course->setPrixCourse($requestData['prix_course'] ?? null);
        $course->setDistance($requestData['distance'] ?? null);
        $course->setLieuPriseCourse($requestData['lieu_prise_course'] ?? null);
        $course->setDestinationCourse($requestData['destination_course'] ?? null);
        $course->setStatut($requestData['statut'] ?? null);
        $course->setTypeTarif($requestData['typetarif'] ?? null);
        $course->setHeuredeCommande($requestData['orderTime'] ?? null);
        $course->setClient($requestData['client_id'] ?? null);
        $course->setMethodePayement($requestData['paymentMethod'] ?? null);
        // Si vous avez besoin d'associer un chauffeur ou un client, ajoutez le code ici
    
        $this->entityManager->persist($course);
        $this->entityManager->flush();
    
        // Récupérer l'ID de l'enregistrement créé
        $courseId = $course->getId();
        $statut = $course->getStatut();
    
        return new JsonResponse(['id' => $courseId,'statut' => $statut ,'message' => 'Course created successfully'], Response::HTTP_CREATED);
    }
    
    #[Route('/api/courses/{id}', name: 'course_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $course = $this->courseRepository->find($id);

        if (!$course) {
            return new JsonResponse(['error' => 'Course not found'], Response::HTTP_NOT_FOUND);
        }

        $requestData = json_decode($request->getContent(), true);

        $course->setDurée($requestData['duree'] ?? $course->getDurée());
        $course->setPrixCourse($requestData['prix_course'] ?? $course->getPrixCourse());
        $course->setDistance($requestData['distance'] ?? $course->getDistance());
        $course->setLieuPriseCourse($requestData['lieu_prise_course'] ?? $course->getLieuPriseCourse());
        $course->setDestinationCourse($requestData['destination_course'] ?? $course->getDestinationCourse());
        $course->setStatut($requestData['statut'] ?? $course->getStatut());
        // Si vous avez besoin d'associer un chauffeur ou un client, ajoutez le code ici

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Course updated successfully'], Response::HTTP_OK);
    }

    #[Route('/api/courses/{id}', name: 'course_status', methods: ['GET'])]
    public function getCourseStatus(int $id): JsonResponse
    {
        $course = $this->entityManager->getRepository(Course::class)->find($id);

        if (!$course) {
            return $this->json(['error' => 'Course not found'], 404);
        }

        return $this->json(['status' => $course->getStatut()]);
    }

    #[Route('/api/courses/{id}', name: 'course_delete', methods: ['DELETE'])]
    public function SupprimerCourses(int $id): JsonResponse
    {
        $course = $this->courseRepository->find($id);

        if (!$course) {
            return new JsonResponse(['error' => 'Course not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($course);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Course deleted successfully'], Response::HTTP_OK);
    }

    private function serializeCourse(Course $course): array
    {
        return [
            'id' => $course->getId(),
            'duree' => $course->getDurée(),
            'prix_course' => $course->getPrixCourse(),
            'distance' => $course->getDistance(),
            'lieu_prise_course' => $course->getLieuPriseCourse(),
            'destination_course' => $course->getDestinationCourse(),
            'statut' => $course->getStatut(),
            'chauffeur_id' => $course->getChauffeur() ? $course->getChauffeur()->getId() : null,
            'client_id' => $course->getClientt(),
        ];
    }


    //Abonnements


    #[Route('/api/abonnements', name: 'abonnement_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $abonnements = $this->abonnementRepository->findAll();
        $data = [];

        foreach ($abonnements as $abonnement) {
            $data[] = [
                'id' => $abonnement->getId(),
                'etat' => $abonnement->getEtat(),
                'lieu_depart' => $abonnement->getLieuDepart(),
                'lieu_destination' => $abonnement->getLieuDestination(),
                'date_depart' => $abonnement->getDateDepart()->format('Y-m-d H:i:s'),
                'date_reservation' => $abonnement->getDateReservation()->format('Y-m-d H:i:s'),
                'prix_abonnement' => $abonnement->getPrixAbonnement(),
                'chauffeur_id' => $abonnement->getChauffeur() ? $abonnement->getChauffeur()->getId() : null,
                'client_id' => $abonnement->getClient() ? $abonnement->getClient()->getId() : null,
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/api/abonnements/{id}', name: 'abonnement_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $abonnement = $this->abonnementRepository->find($id);

        if (!$abonnement) {
            return new JsonResponse(['error' => 'Abonnement not found'], Response::HTTP_NOT_FOUND);
        }

        $data = [
            'id' => $abonnement->getId(),
            'etat' => $abonnement->getEtat(),
            'lieu_depart' => $abonnement->getLieuDepart(),
            'lieu_destination' => $abonnement->getLieuDestination(),
            'date_depart' => $abonnement->getDateDepart()->format('Y-m-d H:i:s'),
            'date_reservation' => $abonnement->getDateReservation()->format('Y-m-d H:i:s'),
            'prix_abonnement' => $abonnement->getPrixAbonnement(),
            'chauffeur_id' => $abonnement->getChauffeur() ? $abonnement->getChauffeur()->getId() : null,
            'client_id' => $abonnement->getClient() ? $abonnement->getClient()->getId() : null,
        ];

        return new JsonResponse($data);
    }
       #[Route('/api/abonnements', name: 'abonnement_create', methods: ['POST'])]
       public function create(Request $request): JsonResponse
   {
       $requestData = json_decode($request->getContent(), true);
   
       $abonnement = new Abonnement();
   
       $abonnement->setEtat($requestData['etat'] ?? null);
       $abonnement->setLieuDepart($requestData['lieu_depart'] ?? null);
       $abonnement->setLieuDestination($requestData['lieu_destination'] ?? null);
       $abonnement->setDateDepart(new \DateTime($requestData['date_depart']) ?? null);
       $abonnement->setDateReservation(new \DateTime($requestData['date_reservation']) ?? null);
       $abonnement->setPrixAbonnement($requestData['prix_abonnement'] ?? null);
   
       // Vous devrez probablement ajouter la logique pour associer un chauffeur et un client
       // $abonnement->setChauffeur($chauffeur);
       // $abonnement->setClient($client);
   
       // Valider les données
       $errors = $this->validator->validate($abonnement);
   
       if (count($errors) > 0) {
           return $this->json(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
       }
   
       // Persister l'abonnement dans la base de données
       $this->entityManager->persist($abonnement);
       $this->entityManager->flush();
   
       // Retourner la réponse JSON
       return $this->json(['message' => 'Abonnement created successfully'], Response::HTTP_CREATED);
   }
   
   #[Route('/api/abonnements/{id}', name: 'abonnement_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
    $abonnement = $this->abonnementRepository->find($id);

    if (!$abonnement) {
        return $this->json(['error' => 'Abonnement not found'], Response::HTTP_NOT_FOUND);
    }

    // Supprimer l'abonnement de la base de données
    $this->entityManager->remove($abonnement);
    $this->entityManager->flush();

    // Retourner la réponse JSON
    return $this->json(['message' => 'Abonnement deleted successfully'], Response::HTTP_OK);
}

}
