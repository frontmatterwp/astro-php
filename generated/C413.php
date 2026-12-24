<?php
namespace AstroPHP\Internal\Generated;
final class C413 {
public static function f413($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($l0 + 320) & 0xFFFFFFFF;
$l5 = $l2 & 65535;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = (unpack('V', $__astroPHP_M, $t0)[1]) ? $l1 : 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l7 = $l1;
do {
do {
do {
$l1 = $l6;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = ($l1 === $l2);
if ($t2) { break 1; }
$l6 = $l1;
$l1 = $l2;
$l7 = $l7;
break 2;
} while (false);
do {
do {
$t3 = $l7;
if ($t3) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t4 = $l7; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l7 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = ($l6 + (__mul32((unpack('V', $__astroPHP_M, $t5)[1]), 12))) & 0xFFFFFFFF;
$l6 = $l6;
} while (false);
$l7 = $l7;
do {
do {
$l6 = $l6;
$t6 = $l6;
if ($t6) { break 1; }
$l7 = (int)(($l1 === $l2));
$l8 = (int)(($l1 === 0));
$l2 = $l2;
$l6 = $l1;
break 2;
} while (false);
$l1 = $l7;
do {
$t7 = ($l6 === $l7);
if ($t7) { break 1; }
$l6 = $l6;
$l1 = $l1;
$l7 = 0;
break 3;
} while (false);
$l7 = 1;
$l8 = 0;
$l2 = $l1;
$l6 = $l6;
} while (false);
$l1 = $l2;
$l2 = (($l8 | $l7) & 1) ? 0 : (($l6 + 12) & 0xFFFFFFFF);
$l7 = 0;
$l6 = 0;
break 2;
} while (false);
$l1 = $l1;
$l6 = $l6;
$l2 = ($l6 + 12) & 0xFFFFFFFF;
$l7 = $l7;
$l6 = $l6;
} while (false);
$l7 = $l7;
$l8 = $l2;
$l9 = $l1;
do {
$l10 = $l6;
$t8 = ($l10 === 0);
if ($t8) { break 1; }
$l1 = $l7;
$l6 = $l8;
$l2 = $l9;
$t9 = $l10 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((ord($__astroPHP_M[$t9])) << (1 & 31)) & 0xFFFFFFFF) + 1103206; if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$t11 = ((((ord($__astroPHP_M[$t10]) | (ord($__astroPHP_M[$t10 + 1]) << 8))) | $l5) === 65535);
if ($t11) { continue 2; }
$t12 = C414::f414($l10, $l1, $l1);
$l2 = $t12;
do {
$t13 = $l0 + 328; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 320; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 !== (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C201::f201($l4);
} while (false);
$t16 = $l0 + 324; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((unpack('V', $__astroPHP_M, $t16)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 328; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l1 = $l7;
$l6 = $l8;
$l2 = $l9;
continue 2;
} while (false);
break;
}
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
