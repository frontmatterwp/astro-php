<?php
namespace AstroPHP\Internal\Generated;
final class C941 {
public static function f941($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l1 = 0;
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l5 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
$l6 = $l5;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l9;
$l10 = $l0;
$l7 = $l7;
$l6 = $l6;
do {
do {
do {
$l0 = $l1;
$t3 = ($l0 > 16);
if ($t3) { break 1; }
$t4 = (($l6 & 65535) === 0);
if ($t4) { break 1; }
$l1 = ((__mul32($l0, 12)) + 1082004) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l0;
do {
$l0 = $l1;
$t5 = (($l0 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$l1 = (ord($__astroPHP_M[$t5]) | (ord($__astroPHP_M[$t5 + 1]) << 8));
$t6 = ((($l1 & $l6) & 65535) === 0);
if ($t6) { break 1; }
$t7 = ((($l1 & $l5) & 65535) === ($l1 & 65535));
if ($t7) { break 3; }
} while (false);
$l1 = ($l0 + 12) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l0 = $l9;
$t8 = ($l9 !== 18);
if ($t8) { continue 1; }
break;
}
$l9 = 17;
break 3;
} while (false);
$l9 = $l9;
$l1 = $l6 & ($l1 ^ 4294967295);
$t9 = (($l0 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l0 = unpack('V', $__astroPHP_M, $t10)[1];
break 3;
} while (false);
$l9 = $l0;
} while (false);
$l1 = $l6;
$l0 = 0;
} while (false);
$l11 = $l6;
$l12 = $l1;
$l13 = $l9;
do {
do {
$l9 = $l0;
$t11 = $l9;
if ($t11) { break 1; }
$l1 = $l7;
$l0 = $l10;
$l6 = 0;
$l9 = $l8;
break 2;
} while (false);
$l1 = ($l7 + 1) & 0xFFFFFFFF;
$l0 = $l7;
$l6 = $l9;
$l9 = $l11;
} while (false);
$l9 = $l9;
$l0 = $l0;
$l7 = $l1;
$l1 = $l6;
$l6 = (int)(($l1 !== 0));
do {
do {
$t12 = $l1;
if ($t12) { break 1; }
$l6 = $l6;
break 2;
} while (false);
do {
$t13 = ($l0 === 0);
if ($t13) { break 1; }
$l6 = $l6;
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = (__indirect(unpack('V', $__astroPHP_M, $t14)[1], 'I32,I32,I32->I32'))($l4, 1101265, 2);
$t16 = $t15;
if ($t16) { break 2; }
} while (false);
C1734::f1734(($l2 + 12) & 0xFFFFFFFF, $l1, $l9);
$t17 = $l2 + 28; $t18 = 27; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 24; $t20 = ($l2 + 12) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = C1870::f1870($l4, $l3, 1049731, ($l2 + 24) & 0xFFFFFFFF);
$l1 = $t21;
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
do {
$t23 = ($l1 === 0);
if ($t23) { break 1; }
do {
$t24 = ($l6 === 4294967295);
if ($t24) { break 1; }
C132::f132(($l2 + 12) & 0xFFFFFFFF);
C106::f106(($l2 + 12) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
break 2;
} while (false);
do {
$t25 = ($l6 === 4294967295);
if ($t25) { break 1; }
C132::f132(($l2 + 12) & 0xFFFFFFFF);
C106::f106(($l2 + 12) & 0xFFFFFFFF);
} while (false);
$l1 = $l13;
$l6 = $l12;
$l7 = $l7;
$l0 = $l0;
$l9 = $l9;
continue 2;
} while (false);
break;
}
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
