<html>
    <form method="POST" action="redirecionar.php">
        <label for="num_a">Numero A: </label>
        <input type="number" name="num_a" placeholder="digite um numero aqui"><br>
        
        <label for="num_b">Numero B: </label>
        <input type="number" name="num_b" placeholder="digite um numero aqui"><br>
        <label>Escolha a operação</label>

        <select name="operacao">
            <option value="soma">Soma</option>
            <option value="sub">Subtração</option>
            <option value="mult">Multiplicação</option>
            <option value="div">Divisão</option>
        </select>
        <input type="submit" > 
    </form>
</html>