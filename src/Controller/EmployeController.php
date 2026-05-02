<?php
namespace App\Controller;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Form\ContratType;
use App\Form\EmployeType;
use App\Repository\EmployeRepository;
use App\Service\IEmployeService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/employes')]
class EmployeController extends AbstractController
{
    public function __construct(
        private IEmployeService $employeService,
        private EmployeRepository $employeRepository,
    ) {}

    #[Route('/', name: 'employe_index', methods: ['GET'])]
    public function index(Request $request, PaginatorInterface $paginator): Response
    {
        $query = $this->employeRepository->createQueryBuilder('e')
            ->leftJoin('e.contrats', 'c')->addSelect('c')
            ->orderBy('e.nom', 'ASC')
            ->getQuery();

        $employes = $paginator->paginate($query, $request->query->getInt('page', 1), 10);

        return $this->render('employe/index.html.twig', ['employes' => $employes]);
    }

    #[Route('/nouveau', name: 'employe_create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        $employe = new Employe();
        $form    = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->creerEmploye($employe);
            if ($result->isSuccess()) {
                $this->addFlash('success', 'Employe cree avec succes.');
                return $this->redirectToRoute('employe_index');
            }
            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('employe/create.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/{id}/modifier', name: 'employe_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        $employe = $this->employeRepository->find($id);
        if (!$employe) { throw $this->createNotFoundException('Employe introuvable.'); }

        $form = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->creerEmploye($employe);
            if ($result->isSuccess()) {
                $this->addFlash('success', 'Employe modifie avec succes.');
                return $this->redirectToRoute('employe_index');
            }
            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('employe/edit.html.twig', [
            'form'    => $form->createView(),
            'employe' => $employe,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'employe_delete', methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            $result = $this->employeService->supprimerEmploye($id);
            $this->addFlash($result->isSuccess() ? 'success' : 'error',
                $result->isSuccess() ? 'Employe supprime.' : $result->getErrorMessage());
        }
        return $this->redirectToRoute('employe_index');
    }

    #[Route('/{id}', name: 'employe_details', methods: ['GET'])]
    public function details(int $id): Response
    {
        $employe = $this->employeRepository->find($id);
        if (!$employe) { throw $this->createNotFoundException('Employe introuvable.'); }
        return $this->render('employe/details.html.twig', ['employe' => $employe]);
    }

    #[Route('/{id}/contrat', name: 'employe_ajouter_contrat', methods: ['GET', 'POST'])]
    public function ajouterContrat(int $id, Request $request): Response
    {
        $employe = $this->employeRepository->find($id);
        if (!$employe) { throw $this->createNotFoundException('Employe introuvable.'); }

        $contrat = new Contrat();
        $form    = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->ajouterContrat($employe, $contrat);
            if ($result->isSuccess()) {
                $this->addFlash('success', 'Contrat ajoute avec succes.');
                return $this->redirectToRoute('employe_details', ['id' => $id]);
            }
            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('employe/ajouter_contrat.html.twig', [
            'form'    => $form->createView(),
            'employe' => $employe,
        ]);
    }
}
