<?php
namespace AstroPHP\Internal\Generated;
final class C1828 {
public static function f1828($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
$t0 = ($l1 < 9);
if ($t0) { break 1; }
$t1 = C1819::f1819($l1, $l0);
$l1 = $t1;
break 2;
} while (false);
$t2 = C1820::f1820($l0);
$l1 = $t2;
} while (false);
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 3) === 0);
if ($t5) { break 1; }
$t6 = ($l0 === 0);
if ($t6) { break 1; }
__fill($__astroPHP_M, $l1, 0, $l0);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
