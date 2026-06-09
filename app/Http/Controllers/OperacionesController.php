<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function cuadratica($a, $b, $c)
    {
        $discriminante = $b * $b - 4 * $a * $c;

        if ($discriminante < 0) {
            return "La ecuación no tiene soluciones reales.";
        }

        $raiz1 = (-$b + sqrt($discriminante)) / (2 * $a);
        $raiz2 = (-$b - sqrt($discriminante)) / (2 * $a);

        return "Las soluciones son: " . $raiz1 . " y " . $raiz2;
    }

    public function areaTriangulo($base, $altura)
    {
        $area = ($base * $altura) / 2;

        return "El área del triángulo es: " . $area;
    }

    public function areaCirculo($radio)
    {
        $area = pi() * $radio * $radio;

        return "El área del círculo es: " . $area;
    }

    public function factorial($num)
    {
        $factorial = 1;

        for ($i = 1; $i <= $num; $i++) {
            $factorial = $factorial * $i;
        }

        return "El factorial de " . $num . " es: " . $factorial;
    }

    public function primo($num)
    {
        $contador = 0;

        for ($i = 1; $i <= $num; $i++) {
            if ($num % $i == 0) {
                $contador++;
            }
        }

        if ($contador == 2) {
            return $num . " es primo.";
        }

        return $num . " no es primo.";
    }

    public function amigos($num1, $num2)
    {
        $suma1 = 0;
        $suma2 = 0;

        for ($i = 1; $i < $num1; $i++) {
            if ($num1 % $i == 0) {
                $suma1 = $suma1 + $i;
            }
        }

        for ($i = 1; $i < $num2; $i++) {
            if ($num2 % $i == 0) {
                $suma2 = $suma2 + $i;
            }
        }

        if ($suma1 == $num2 && $suma2 == $num1) {
            return $num1 . " y " . $num2 . " son números amigos.";
        }

        return $num1 . " y " . $num2 . " no son números amigos.";
    }
    } 