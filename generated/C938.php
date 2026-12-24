<?php
namespace AstroPHP\Internal\Generated;
final class C938 {
public static function f938($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0.0;
return $s0;
} while (false);
$l2 = ($l0 + 1) & 0xFFFFFFFF;
do {
do {
$t1 = $l1 & 1;
if ($t1) { break 1; }
$l3 = $l2;
$l5 = 0.0;
$l2 = $l0;
break 2;
} while (false);
$l5 = 0.0;
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$t3 = ($l3 === 95);
if ($t3) { break 1; }
$l4 = $l3 & 15;
$l5 = (float)((($l3 < 65)) ? $l4 : (($l4 + 9) & 0xFFFFFFFF));
} while (false);
$l3 = ($l2 + ((int)(($l1 !== 1)))) & 0xFFFFFFFF;
$l6 = $l5;
$l5 = $l6;
$l2 = $l2;
$l6 = $l6;
} while (false);
$l4 = $l2;
$l5 = $l5;
$l3 = $l3;
$l6 = $l6;
do {
$t4 = ($l1 === 1);
if ($t4) { break 1; }
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$l1 = $l3;
$l5 = $l5;
$l0 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l1 = $l1;
do {
do {
$t5 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l0 = ord($__astroPHP_M[$t5]);
$t6 = ($l0 !== 95);
if ($t6) { break 1; }
$l5 = $l5;
break 2;
} while (false);
$l3 = $l0 & 15;
$t7 = C1941::f1941($l5, 16.0, (float)((($l0 < 65)) ? $l3 : (($l3 + 9) & 0xFFFFFFFF)));
$l5 = $t7;
} while (false);
$l5 = $l5;
$l0 = ($l1 + ((int)(($l1 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l1 = ord($__astroPHP_M[$t8]);
$t9 = ($l1 !== 95);
if ($t9) { break 1; }
$l5 = $l5;
break 2;
} while (false);
$l3 = $l1 & 15;
$t10 = C1941::f1941($l5, 16.0, (float)((($l1 < 65)) ? $l3 : (($l3 + 9) & 0xFFFFFFFF)));
$l5 = $t10;
} while (false);
$l3 = (int)(($l0 !== $l2));
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
$l6 = $l5;
$l5 = $l6;
$l0 = $l0;
$l6 = $l6;
$t11 = $l3;
if ($t11) { continue 1; }
break;
}
} while (false);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
