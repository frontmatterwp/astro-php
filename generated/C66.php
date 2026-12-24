<?php
namespace AstroPHP\Internal\Generated;
final class C66 {
public static function f66($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l0 === 0);
if ($t1) { break 1; }
C1567::f1567($l2, $l1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 12; $t4 = ord($__astroPHP_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1048576, 4, 1048644);
C1503::f1503(($l2 + 8) & 0xFFFFFFFF, 1048652, 7, ($l0 + 8) & 0xFFFFFFFF);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C1546::f1546(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
C1622::f1622(unpack('V', $__astroPHP_M, $t10)[1], ord($__astroPHP_M[$t11]));
break 2;
} while (false);
C111::f111($l1, 1048623, 4);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
