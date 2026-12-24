<?php
namespace AstroPHP\Internal\Generated;
final class C67 {
public static function f67($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1568::f1568(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4;
if ($t3) { break 1; }
$l5 = $l3;
break 2;
} while (false);
$l4 = __mul32($l4, 20);
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
$l4 = $l4;
do {
$l3 = $l3;
$t5 = ($l3 === 0);
if ($t5) { break 1; }
do {
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l6 !== (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C1804::f1804($l1, 44);
break 2;
} while (false);
$t9 = $l1 + 8; $t10 = ($l6 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (((unpack('V', $__astroPHP_M, $t11)[1]) + $l6) & 0xFFFFFFFF); $t13 = 44; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
} while (false);
C68::f68($l0, $l1);
$l6 = ($l4 + 4294967276) & 0xFFFFFFFF;
$l4 = $l6;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$l5 = $l5;
$t14 = $l6;
if ($t14) { continue 1; }
break;
}
} while (false);
C1623::f1623($l1, $l5);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
