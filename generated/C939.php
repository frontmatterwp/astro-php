<?php
namespace AstroPHP\Internal\Generated;
final class C939 {
public static function f939($l0, $l1) {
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
$l3 = ($l2 + ((int)(($l1 !== 1)))) & 0xFFFFFFFF;
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$l6 = (($l4 === 95)) ? (0.0) : ((float)($l4 & 7));
$l5 = $l6;
$l2 = $l2;
$l6 = $l6;
} while (false);
$l4 = $l2;
$l5 = $l5;
$l3 = $l3;
$l6 = $l6;
do {
$t3 = ($l1 === 1);
if ($t3) { break 1; }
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
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l0 = ord($__astroPHP_M[$t4]);
$t5 = ($l0 !== 95);
if ($t5) { break 1; }
$l5 = $l5;
break 2;
} while (false);
$t6 = C1941::f1941($l5, 8.0, (float)($l0 & 7));
$l5 = $t6;
} while (false);
$l5 = $l5;
$l0 = ($l1 + ((int)(($l1 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l1 = ord($__astroPHP_M[$t7]);
$t8 = ($l1 !== 95);
if ($t8) { break 1; }
$l5 = $l5;
break 2;
} while (false);
$t9 = C1941::f1941($l5, 8.0, (float)($l1 & 7));
$l5 = $t9;
} while (false);
$l3 = (int)(($l0 !== $l2));
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
$l6 = $l5;
$l5 = $l6;
$l0 = $l0;
$l6 = $l6;
$t10 = $l3;
if ($t10) { continue 1; }
break;
}
} while (false);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
