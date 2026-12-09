<?php 
declare(strict_types=1);

class ChamadoController{
public function index():void{
    echo "<h2>Logitech Sistemas - Listagem de chamados</h2>";
    echo "<p> Rota padrão adicionada com sucesso</p>";
        
} 

public function criar(): void{
    echo "<h1> Formulario para novo chamado </h1>";
    
}

public function exibir(string $id = '0'): void{
    echo "<h2> Detalhes do chamado tecnico #{$id} </h2>";

}
}
?>