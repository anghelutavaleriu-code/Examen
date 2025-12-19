<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\Controller;
use App\Models\Bock;



class BocksController extends Controller
{
    public function index(Request $request, Response $response, array $args = []){
        $bocks = Bock::all();

        $response->getBody()->write($this->view('bocks/index.view.php', [
            'bocks' => $bocks
        ]));

        return $response;
    }

    public function create(Request $request, Response $response, $args){
        $response->getBody()->write($this->view('bocks/create.view.php', ['errors' => [], 'old' => []]));
        return $response;
    }

    public function store(Request $request, Response $response, $args)
    {
        $data = $request->getParsedBody() ?: [];

        $payload = [
            'title' => isset($data['title']) ? trim($data['title']) : null,
            'author' => isset($data['author']) ? trim($data['author']) : null,
            'year' => isset($data['year']) ? trim($data['year']) : null,
            'description' => isset($data['description']) ? trim($data['description']) : null,
        ];

        Bock::create($payload);

        return $response->withHeader('Location', '/bocks')->withStatus(302);
    }
}

?>