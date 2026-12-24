<?php
namespace AstroPHP\Internal\Generated;
final class C1123 {
public static function f1123($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l4 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t11 = $l4;
if ($t11) { continue 1; }
break;
}
} while (false);
do {
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l2 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 4; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
