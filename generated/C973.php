<?php
namespace AstroPHP\Internal\Generated;
final class C973 {
public static function f973($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = ($l1 & 255) + 1104972; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
return ord($__astroPHP_M[$t0]);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
