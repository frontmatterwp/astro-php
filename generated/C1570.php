<?php
namespace AstroPHP\Internal\Generated;
final class C1570 {
public static function f1570($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = ($l1 + (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF;
$l1 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l0;
$l0 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
$l1 = ($l0 + ((int)(($l0 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t2 = ($l0 !== $l2);
if ($t2) { break 1; }
$l0 = $l1;
$l1 = 4294967295;
break 2;
} while (false);
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l4) <= __s32(4294967295));
if ($t4) { break 1; }
$l0 = $l1;
$l1 = $l4 & 255;
break 2;
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l5 = (ord($__astroPHP_M[$t5])) & 63;
$l6 = $l4 & 31;
do {
$t6 = ($l4 > 4294967263);
if ($t6) { break 1; }
$l0 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t7 = $l1 + 1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t7])) & 63);
do {
$t8 = ($l4 >= 4294967280);
if ($t8) { break 1; }
$l0 = ($l1 + 2) & 0xFFFFFFFF;
$l1 = $l5 | (($l6 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l0 = ($l1 + 3) & 0xFFFFFFFF;
$t9 = $l1 + 2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l1 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t9])) & 63)) | ((($l6 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l0 = $l0;
do {
$l1 = $l1;
$t10 = ($l1 === 92);
if ($t10) { break 1; }
$l0 = $l0;
$t11 = ($l1 !== 4294967295);
if ($t11) { continue 2; }
$s0 = 1;
return $s0;
} while (false);
$l1 = ($l0 + ((int)(($l0 !== $l2)))) & 0xFFFFFFFF;
do {
do {
$t12 = ($l0 !== $l2);
if ($t12) { break 1; }
$l0 = $l1;
$l1 = 4294967295;
break 2;
} while (false);
do {
$t13 = $l0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l4 = __s8_32(ord($__astroPHP_M[$t13]));
$t14 = (__s32($l4) <= __s32(4294967295));
if ($t14) { break 1; }
$l0 = $l1;
$l1 = $l4 & 255;
break 2;
} while (false);
$t15 = $l1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l5 = (ord($__astroPHP_M[$t15])) & 63;
$l6 = $l4 & 31;
do {
$t16 = ($l4 > 4294967263);
if ($t16) { break 1; }
$l0 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t17 = $l1 + 1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t17])) & 63);
do {
$t18 = ($l4 >= 4294967280);
if ($t18) { break 1; }
$l0 = ($l1 + 2) & 0xFFFFFFFF;
$l1 = $l5 | (($l6 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l0 = ($l1 + 3) & 0xFFFFFFFF;
$t19 = $l1 + 2; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l1 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t19])) & 63)) | ((($l6 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l4 = $l0;
$l0 = $l4;
$t20 = ($l1 !== 117);
if ($t20) { continue 1; }
break;
}
do {
do {
$l1 = ($l2 - $l4) & 0xFFFFFFFF;
$t21 = ($l1 > 4);
if ($t21) { break 1; }
$l0 = (int)(($l1 === 4));
break 2;
} while (false);
$t22 = $l4 + 4; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l0 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t22])))) > __s32(4294967231)));
} while (false);
$t23 = ($l0 === 0);
if ($t23) { break 2; }
$t24 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l1 = (int)(((ord($__astroPHP_M[$t24])) === 43));
$l0 = ($l4 + $l1) & 0xFFFFFFFF;
$l1 = ($l1) ? 3 : 4;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l1 = $l1;
do {
$l6 = $l0;
$t25 = $l6; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l0 = ord($__astroPHP_M[$t25]);
$l7 = (($l0 > 57)) ? ((((($l0 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l0 + 4294967248) & 0xFFFFFFFF);
$l8 = (int)(($l7 > 15));
$t26 = ($l8 === 0);
if ($t26) { break 1; }
$l7 = $l3;
break 3;
} while (false);
$l0 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l6;
$l7 = $l7 | (($l5 << (4 & 31)) & 0xFFFFFFFF);
$l5 = $l7;
$l7 = $l7;
$t27 = $l6;
if ($t27) { continue 1; }
break;
}
} while (false);
$l5 = $l7;
$l0 = $l5;
$l1 = $l4;
$t28 = $l8;
if ($t28) { continue 1; }
$l0 = $l5;
$l1 = $l4;
$t29 = (($l5 & 4294965248) !== 55296);
if ($t29) { continue 1; }
break;
}
$s0 = 0;
return $s0;
} while (false);
C1898::f1898($l4, $l1, 0, 4, 1116596);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
