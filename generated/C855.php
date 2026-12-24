<?php
namespace AstroPHP\Internal\Generated;
final class C855 {
public static function f855($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 540; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = C1747::f1747(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 184; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 180; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 304; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 308; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C1741::f1741(($l1 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l5 > 5);
if ($t12) { break 1; }
$t13 = ($l5 !== 5);
if ($t13) { break 3; }
$t14 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = (($l2 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = (int)(((((unpack('V', $__astroPHP_M, $t14)[1]) ^ 1869375040) | ((ord($__astroPHP_M[$t15])) ^ 119)) === 0));
break 2;
} while (false);
C1896::f1896(($l1 + 32) & 0xFFFFFFFF, $l2, $l5, 1081844, 5);
C136::f136(($l1 + 20) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
} while (false);
$l2 = 0;
$t17 = ($l5 === 0);
if ($t17) { break 2; }
C856::f856(($l0 + 320) & 0xFFFFFFFF);
$t18 = C857::f857($l3, $l4);
$l2 = $t18;
break 2;
} while (false);
$l2 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 96) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
