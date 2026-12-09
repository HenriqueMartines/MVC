<?php 
declare(strict_types=1);

class TecnicoController{
public function index():void{
    echo "<h2>Logitech Sistemas - Listagem de Tecnicos </h2>";
    echo "<p> Rota padrão adicionada com sucesso</p>";
        
} 


public function perfil(string $id = '0'): void{
    echo "<h2> Detalhes dotecnico #{$id} </h2>";

}
}
?>