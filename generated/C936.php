<?php
namespace AstroPHP\Internal\Generated;
final class C936 {
public static function f936($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0.0;
return $s0;
} while (false);
do {
do {
$l2 = $l1 & 3;
$t1 = $l2;
if ($t1) { break 1; }
$l6 = 0.0;
$l3 = $l0;
break 2;
} while (false);
$l2 = $l2;
$l7 = 0.0;
$l4 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l5;
$l4 = $l4;
$t2 = $l4; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = C1941::f1941($l7, 2.0, (float)((ord($__astroPHP_M[$t2])) & 1));
$l6 = $t3;
$l7 = $l6;
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l3;
$l8 = $l6;
$l6 = $l6;
$l3 = $l3;
$t4 = $l5;
if ($t4) { continue 1; }
break;
}
} while (false);
$l2 = $l3;
$l6 = $l6;
$l7 = $l8;
do {
$t5 = ($l1 < 4);
if ($t5) { break 1; }
$l1 = ($l0 + $l1) & 0xFFFFFFFF;
$l6 = $l6;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t6 = (($l2 + 3) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
$t7 = (($l2 + 2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ord($__astroPHP_M[$t8]);
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = C1941::f1941($l6, 2.0, (float)((ord($__astroPHP_M[$t9])) & 1));
$t11 = C1941::f1941($t10, 2.0, (float)($l3 & 1));
$t12 = C1941::f1941($t11, 2.0, (float)($l5 & 1));
$t13 = C1941::f1941($t12, 2.0, (float)($l4 & 1));
$l7 = $t13;
$l6 = $l7;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$l7 = $l7;
$t14 = ($l4 !== $l1);
if ($t14) { continue 1; }
break;
}
} while (false);
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
