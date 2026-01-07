<?php
// core/Router.php
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/StatistiquesController.php';
require_once __DIR__ . '/../app/controllers/ParametresController.php';
require_once __DIR__ . '/../app/controllers/HistoriqueFlexiblesController.php';
require_once __DIR__ . '/../app/controllers/HistoriquePannesController.php';
require_once __DIR__ . '/../app/controllers/StatistiquesAvanceesController.php';
require_once __DIR__ . '/../app/controllers/StockFlexiblesController.php';
require_once __DIR__ . '/../app/controllers/StockFlexiblesController.php';
require_once __DIR__ . '/../app/controllers/StockFlexiblesController.php';

// Analyse l'URL pour router les requêtes
class Router
{
    public static function route()
    {
        $uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        if ($uri === '' || $uri === false)
            $uri = '/';
        $auth = new AuthController();

        // Routes
        switch ($uri) {
            case '/':
            case '/dashboard':
            case '/Gestion-des-flexibles/public':
            case '/Gestion-des-flexibles/public/':
            case '/Gestion-des-flexibles/public/dashboard':
                // Vérifier si l'utilisateur est connecté
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /Gestion-des-flexibles/public/login');
                    exit;
                }
                $controller = new DashboardController();
                $controller->index();
                break;
            case '/login':
            case '/Gestion-des-flexibles/public/login':
                $controller = new AuthController();
                $controller->login();
                break;
            case '/register':
            case '/Gestion-des-flexibles/public/register':
                $controller = new AuthController();
                $controller->register();
                break;
            case '/logout':
            case '/Gestion-des-flexibles/public/logout':
                $controller = new AuthController();
                $controller->logout();
                break;
            case '/statistiques':
            case '/Gestion-des-flexibles/public/statistiques':
                $controller = new StatistiquesController();
                $controller->index();
                break;
            case '/historique-pannes':
            case '/Gestion-des-flexibles/public/historique-pannes':
                $controller = new HistoriquePannesController();
                $controller->index();
                return;
            case '/historique-flexibles':
            case '/Gestion-des-flexibles/public/historique-flexibles':
                $controller = new HistoriqueFlexiblesController();
                $controller->index();
                break;
            case '/Gestion-des-flexibles/public/parametres':
                $controller = new ParametresController();
                $controller->index();
                break;
            case '/ajouter-flexible':
            case '/Gestion-des-flexibles/public/ajouter-flexible':
            case '/Gestion-des-flexibles/public/ajouterFlexible':
                require_once __DIR__ . '/../app/controllers/AjouterFlexibleController.php';
                $controller = new AjouterFlexibleController();
                $controller->index();
                break;
            case '/catalogue':
            case '/Gestion-des-flexibles/public/catalogue':
                require_once __DIR__ . '/../app/controllers/CatalogueController.php';
                $controller = new CatalogueController();
                $controller->index();
                break;
            case '/Gestion-des-flexibles/public/statistiques-avancees':
                $controller = new StatistiquesAvanceesController();
                $controller->index();
                return;
            case '/Gestion-des-flexibles/public/stock-flexibles':
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /Gestion-des-flexibles/public/login');
                    exit;
                }
                $controller = new StockFlexiblesController();
                $controller->index();
                break;
            default:
                // Gestion des actions du dashboard
                if (strpos($uri, '/Gestion-des-flexibles/public/') === 0) {
                    require_once __DIR__ . '/../app/controllers/DashboardController.php';
                    $controller = new DashboardController();
                    
                    // Vérifier l'action
                    $action = $_GET['action'] ?? 'index';
                    
                    switch ($action) {
                        case 'detailFlexible':
                            $controller->detailFlexible();
                            break;
                        case 'editFlexible':
                            $controller->editFlexible();
                            break;
                        case 'updateStatus':
                            $controller->updateStatus();
                            break;
                        case 'deleteFlexible':
                            $controller->deleteFlexible();
                            break;
                        case 'addPanne':
                            $controller->addPanne();
                            break;
                        case 'deletePanne':
                            $controller->deletePanne();
                            break;
                        case 'exportExcel':
                            $controller->exportExcel();
                            break;
                        default:
                            $controller->index();
                            break;
                    }
                    return;
                }
                // Page 404 ou redirection vers dashboard
                header('Location: /Gestion-des-flexibles/public/dashboard');
                exit;
        }
    }
}
