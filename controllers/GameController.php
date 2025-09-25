<?php
class GameController {

    // 👇 MÉTODO ALTERADO 👇
    public function list(){
        // 1. Buscamos TODOS os jogos do banco de dados.
        // A lógica de filtrar por uma categoria específica foi removida daqui,
        // pois a nova view exibe todas as categorias de uma vez.
        $allGames = Game::all();

        // 2. Criamos um novo array para agrupar os jogos por categoria.
        $groupedGames = [];
        foreach ($allGames as $game) {
            // Usamos o nome da categoria como "chave" do nosso novo array.
            $categoryName = $game['category_name'] ?? 'Sem Categoria';
            
            // Se a categoria ainda não existe no array, nós a criamos.
            if (!isset($groupedGames[$categoryName])) {
                $groupedGames[$categoryName] = [];
            }
            
            // Adicionamos o jogo atual dentro de sua respectiva categoria.
            $groupedGames[$categoryName][] = $game;
        }

        // 3. Enviamos o novo array '$groupedGames' para a view.
        // É importante que sua view agora use a variável '$groupedGames' no loop.
        require __DIR__ . '/../views/games/list.php';
    }

    // --- O RESTANTE DO CÓDIGO CONTINUA IGUAL ---

    public function showCreate(){
        $this->authorize();
        $categories = Category::all();
        require __DIR__ . '/../views/games/create.php';
    }

    public function create(){
        $this->authorize();
        $g = new Game();
        $g->setTitle($_POST['title'] ?? '');
        $g->setPrice($_POST['price'] ?? 0);
        $g->setCategoryId($_POST['category_id'] ?? null);
        $g->setSteamKey($_POST['steam_key'] ?? '');
        $g->setDescription($_POST['description'] ?? '');
        $g->save();
        header('Location: index.php?route=games');
        exit;
    }

    private function authorize(){
        if(empty($_SESSION['user_id'])) {
            $_SESSION['flash'] = 'Faça login para acessar';
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function view(){
        $id = $_GET['id'] ?? null;
        $game = Game::find($id);
        if(!$game){ echo 'Jogo não encontrado'; return; }
        require __DIR__ . '/../views/games/view.php';
    }
}