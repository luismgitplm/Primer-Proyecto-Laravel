<?php 
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class OperacionController extends Controller
{
    // función inicial, lo que se debe mostrar 
    //cuando se entra al formulario por get

    function index()
    {
        return view('suma', ['resul' => null]);
    }

    function suma(Request $request)
    {     // recibe una request con data
        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');
        $operacion = $request->input('operacion');
        

        switch ($operacion){
            case 'sumar':
                $resultado = $numero1 + $numero2;
                break;
            case 'restar':
                $resultado = $numero1 - $numero2;
                break;
            case 'multiplicar':
                $resultado = $numero1 * $numero2;
                break;
            case 'dividir':
                $resultado = $numero1 / $numero2;
        }
           
        // echo "El resultado es $resultado
        return view('suma', ['resul' => $resultado,'oper' => $operacion]); 
    }
}