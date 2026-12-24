<?php
namespace AstroPHP\Internal\Generated;
final class C1130 {
public static function f1130($l0, $l1, $l2) {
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
$l1 = $l0;
$l0 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l0;
$l3 = $l3;
$l0 = $l1;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l5 = $l3;
$l0 = $l0;
$l3 = ($l5 - $l0) & 0xFFFFFFFF;
$t8 = ($l3 >= 8);
if ($t8) { break 1; }
$l3 = $l5;
$l0 = $l0;
break 2;
} while (false);
do {
$t9 = $l0; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = unpack('P', $__astroPHP_M, $t9)[1];
$l9 = $l8 & -9187201950435737472;
$l8 = ((((__add64(($l8 ^ 2459565876494606882), -72340172838076673)) | (__add64($l8, -2314885530818453536))) | (__add64(($l8 ^ 6655295901103053916), -72340172838076673))) & ($l9 ^ -9187201950435737472)) | ((__add64(($l8 ^ -1157442765409226769), -72340172838076673)) & $l9);
$t10 = ($l8 === 0);
if ($t10) { break 1; }
$l0 = $l0;
$l3 = $l5;
$l8 = $l8;
break 3;
} while (false);
$l6 = ($l0 + $l3) & 0xFFFFFFFF;
$l1 = ($l0 + 8) & 0xFFFFFFFF;
do {
$l0 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t11 = ($l0 < 8);
if ($t11) { break 1; }
$l0 = $l0;
$l3 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
do {
$l3 = $l3;
$t12 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l8 = unpack('P', $__astroPHP_M, $t12)[1];
$l9 = $l8 & -9187201950435737472;
$l8 = ((((__add64(($l8 ^ 2459565876494606882), -72340172838076673)) | (__add64($l8, -2314885530818453536))) | (__add64(($l8 ^ 6655295901103053916), -72340172838076673))) & ($l9 ^ -9187201950435737472)) | ((__add64(($l8 ^ -1157442765409226769), -72340172838076673)) & $l9);
$t13 = ($l8 === 0);
if ($t13) { break 1; }
$l0 = $l3;
$l3 = $l6;
$l8 = $l8;
break 5;
} while (false);
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l0 = $l1;
$l7 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l7;
$t14 = ($l1 >= 8);
if ($t14) { continue 1; }
break;
}
$l3 = $l6;
$l0 = $l7;
break 2;
} while (false);
$l3 = $l6;
$l0 = $l1;
} while (false);
do {
$l0 = $l0;
$l7 = $l3;
$t15 = ($l0 === $l7);
if ($t15) { break 1; }
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t16 = (($l0 + $l3) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l1 = ord($__astroPHP_M[$t16]);
$t17 = $l1 + 1139979; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l6 = ord($__astroPHP_M[$t17]);
$t18 = $l6;
if ($t18) { break 2; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l1;
$t19 = ((($l0 + $l1) & 0xFFFFFFFF) === $l7);
if ($t19) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l7;
$l0 = $l0;
$l6 = $l6;
$l3 = $l3;
$l1 = $l1;
break 3;
} while (false);
C1798::f1798($l2, $l4, ($l5 - $l4) & 0xFFFFFFFF);
do {
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l0 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l0 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1804::f1804($l2, 34);
return;
} while (false);
$t23 = $l2 + 8; $t24 = ($l0 + 1) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (((unpack('V', $__astroPHP_M, $t25)[1]) + $l0) & 0xFFFFFFFF); $t27 = 34; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
return;
} while (false);
$l7 = $l3;
$l3 = $l0;
$l0 = $l3;
$l1 = (((__ctz64($l8)) & 0xFFFFFFFF)) >> (3 & 31);
$t28 = (($l3 + $l1) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l5 = ord($__astroPHP_M[$t28]);
$t29 = $l5 + 1139979; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l6 = ord($__astroPHP_M[$t29]);
$l3 = $l1;
$l1 = $l5;
} while (false);
$l5 = $l1;
$l1 = $l7;
$l0 = ($l0 + $l3) & 0xFFFFFFFF;
$l3 = $l6;
$t30 = (($l3 & 255) !== 88);
if ($t30) { break 2; }
do {
$t31 = $l0 + 1; if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$t32 = (((ord($__astroPHP_M[$t31]) | (ord($__astroPHP_M[$t31 + 1]) << 8))) === 48575);
if ($t32) { break 1; }
$l3 = $l1;
$l0 = ($l0 + 3) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C1798::f1798($l2, $l4, ($l0 - $l4) & 0xFFFFFFFF);
$l6 = ($l0 + 3) & 0xFFFFFFFF;
$l3 = ($l1 - $l6) & 0xFFFFFFFF;
$t33 = ($l3 <= 3);
if ($t33) { break 2; }
$l7 = ($l0 + 7) & 0xFFFFFFFF;
$l3 = ((($l7 + $l3) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
$t34 = $l0 + 3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) === 1684432486);
if ($t35) { break 1; }
C1798::f1798($l2, 1110984, 2);
$l3 = $l3;
$l1 = $l7;
$l0 = $l6;
continue 4;
} while (false);
C1798::f1798($l2, 1110965, 3);
$l3 = $l3;
$l1 = $l7;
$l0 = $l7;
continue 3;
} while (false);
C1798::f1798($l2, $l4, ($l0 - $l4) & 0xFFFFFFFF);
C1799::f1799($l3, $l5, $l2);
$l7 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = ((($l7 + ($l0 ^ 4294967295)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l1 = $l7;
$l0 = $l7;
continue 2;
} while (false);
break;
}
C1902::f1902(1110968);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
