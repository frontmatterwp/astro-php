<?php
namespace AstroPHP\Internal\Generated;
final class C428 {
public static function f428($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
$l1 = $l0;
break 2;
} while (false);
$t1 = $l3 + 10; $t2 = $l2; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
do {
do {
$t3 = (($l2 & 65535) === 0);
if ($t3) { break 1; }
$l1 = 0;
$l4 = $l2;
$l5 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
$l6 = $l4;
$l8 = $l1;
do {
do {
do {
do {
do {
$l4 = $l5;
$t4 = ($l4 <= 16);
if ($t4) { break 1; }
$l1 = $l4;
break 2;
} while (false);
do {
$t5 = $l6 & 65535;
if ($t5) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$l1 = ((__mul32($l4, 12)) + 1082012) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l5 = $l1;
$t6 = $l5; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$l1 = (ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8));
$t7 = ((($l1 & $l6) & 65535) === 0);
if ($t7) { break 1; }
$t8 = ((($l1 & $l2) & 65535) === ($l1 & 65535));
if ($t8) { break 4; }
} while (false);
$l1 = ($l5 + 12) & 0xFFFFFFFF;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t9 = ($l5 !== 18);
if ($t9) { continue 1; }
break;
}
$l1 = 17;
} while (false);
$l5 = 1;
$l9 = $l6;
$l10 = $l1;
$t10 = ((($l8 | ((int)((($l6 & 65535) === 0)))) & 1) === 0);
if ($t10) { break 3; }
$t11 = ($l7 === 1);
if ($t11) { break 2; }
$t12 = $l3 + 28; $t13 = 22; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = ($l3 + 10) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C1858::f1858(($l3 + 12) & 0xFFFFFFFF, 1049655, ($l3 + 24) & 0xFFFFFFFF);
$t16 = C1730::f1730($l0, ($l3 + 12) & 0xFFFFFFFF);
$l1 = $t16;
break 6;
} while (false);
$l5 = $l8;
$l9 = $l6 & ($l1 ^ 4294967295);
$l10 = $l4;
break 2;
} while (false);
$t17 = $l3 + 28; $t18 = 22; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 24; $t20 = ($l3 + 10) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C1858::f1858(($l3 + 12) & 0xFFFFFFFF, 1059374, ($l3 + 24) & 0xFFFFFFFF);
$t21 = C1730::f1730($l0, ($l3 + 12) & 0xFFFFFFFF);
$l1 = $t21;
break 4;
} while (false);
$l1 = $l5;
$l4 = $l9;
$l5 = $l10;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = C1634::f1634($l0, 1100160, 30);
$l1 = $t22;
} while (false);
$l1 = $l1;
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
