<?php
namespace AstroPHP\Internal\Generated;
final class C1136 {
public static function f1136($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
C1804::f1804($l2, 34);
break 2;
} while (false);
$t3 = $l2 + 8; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF); $t7 = 34; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
$l3 = ($l0 + $l1) & 0xFFFFFFFF;
$l0 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l3 = $l3;
$l4 = $l0;
$l5 = ($l3 - $l4) & 0xFFFFFFFF;
$t8 = ($l5 >= 8);
if ($t8) { break 1; }
$l0 = $l3;
$l3 = $l4;
break 2;
} while (false);
$l0 = $l4;
$l3 = $l3;
$t9 = $l4; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = unpack('P', $__astroPHP_M, $t9)[1];
$l8 = (($l8 ^ -1) & (((__add64(($l8 ^ 2459565876494606882), -72340172838076673)) | (__add64($l8, -2314885530818453536))) | (__add64(($l8 ^ 6655295901103053916), -72340172838076673)))) & -9187201950435737472;
$l9 = $l8;
$t10 = ($l8 !== 0);
if ($t10) { break 2; }
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
do {
$l3 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t11 = ($l3 < 8);
if ($t11) { break 1; }
$l3 = $l3;
$l0 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
do {
$l0 = $l0;
$t12 = $l0; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l8 = unpack('P', $__astroPHP_M, $t12)[1];
$l8 = (($l8 ^ -1) & (((__add64(($l8 ^ 2459565876494606882), -72340172838076673)) | (__add64($l8, -2314885530818453536))) | (__add64(($l8 ^ 6655295901103053916), -72340172838076673)))) & -9187201950435737472;
$t13 = ($l8 === 0);
if ($t13) { break 1; }
$l0 = $l0;
$l3 = $l6;
$l9 = $l8;
break 5;
} while (false);
$l1 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l1;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l0 = $l7;
$t14 = ($l1 >= 8);
if ($t14) { continue 1; }
break;
}
$l0 = $l6;
$l3 = $l7;
break 2;
} while (false);
$l0 = $l6;
$l3 = $l1;
} while (false);
do {
$l3 = $l3;
$l7 = $l0;
$t15 = ($l3 === $l7);
if ($t15) { break 1; }
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
$t16 = (($l3 + $l0) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l1 = ord($__astroPHP_M[$t16]);
$t17 = $l1 + 1140235; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l6 = ord($__astroPHP_M[$t17]);
$t18 = $l6;
if ($t18) { break 2; }
$l1 = ($l0 + 1) & 0xFFFFFFFF;
$l0 = $l1;
$t19 = ((($l3 + $l1) & 0xFFFFFFFF) === $l7);
if ($t19) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l7;
$l3 = $l3;
$l0 = $l0;
$l1 = $l1;
$l6 = $l6;
break 3;
} while (false);
C1798::f1798($l2, $l4, $l5);
do {
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l3 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1804::f1804($l2, 34);
return;
} while (false);
$t23 = $l2 + 8; $t24 = ($l3 + 1) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (((unpack('V', $__astroPHP_M, $t25)[1]) + $l3) & 0xFFFFFFFF); $t27 = 34; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
return;
} while (false);
$l7 = $l3;
$l1 = $l0;
$l3 = $l1;
$l6 = (((__ctz64($l9)) & 0xFFFFFFFF)) >> (3 & 31);
$l0 = $l6;
$t28 = (($l1 + $l6) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l6 = ord($__astroPHP_M[$t28]);
$l1 = $l6;
$t29 = $l6 + 1140235; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l6 = ord($__astroPHP_M[$t29]);
} while (false);
$l3 = ($l3 + $l0) & 0xFFFFFFFF;
C1798::f1798($l2, $l4, ($l3 - $l4) & 0xFFFFFFFF);
C1799::f1799($l6, $l1, $l2);
$l0 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = ((($l0 + ($l3 ^ 4294967295)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
$l0 = $l0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
