<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sumando</title>
</head>
<body>
    <h1>Dame dos números y elige una operación</h1>
    <!-- las líneas que empiezan por @ son directivas blade -->
    <form action="/suma" method="POST">
        @csrf  
        <label for="numero1">Número 1:</label>
        <input type="text" name="numero1" id="numero1"><br>
        <label for="numero2">Número 2:</label>
        <input type="text" name="numero2" id="numero2"><br>
        <select name="operacion" id="operacion">
            <option value="sumar">+</option>
            <option value="restar">-</option>
            <option value="multiplicar">*</option>
            <option value="dividir">/</option>
        </select>
        <input type="submit" value="enviar">
    </form>
    @if(isset($resul))
        <h3>Resultado de {{$oper}}: {{$resul}}</h3>
    @endif
</body>
</html>