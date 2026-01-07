<?php
require_once __DIR__ . '/../models/Flexible.php';

class CatalogueController
{
    public function index()
    {
        $flexibleModel = new Flexible();
        
        // Récupérer les parts du catalogue (table parts_nb)
        $catalogueParts = $flexibleModel->getCatalogueParts();
        
        // Récupérer les flexibles (table flexibles)
        $flexiblesData = $flexibleModel->getFlexiblesForCatalogue();
        
        // Combiner les deux listes
        $flexibles = array_merge($catalogueParts, $flexiblesData);
        
        // Pagination
        $perPage = 9;
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $total = count($flexibles);
        $totalPages = (int) ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $flexiblesPage = array_slice($flexibles, $offset, $perPage);
        
        // Charger les schémas pour chaque référence du catalogue affiché
        $schemas = [];
        foreach ($flexiblesPage as $f) {
            $schemas[$f['reference']] = $flexibleModel->getSchemaParts($f['reference']);
        }
        
        include __DIR__ . '/../views/catalogue.php';
    }
}
