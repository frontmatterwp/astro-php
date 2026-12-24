<?php
namespace AstroPHP\Internal\Generated;
final class C335 {
public static function f335($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 56; $t7 = ($l1 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = (($l0 + 73) & 0xFFFFFFFF); $t9 = 1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
do {
$t10 = $l0 + 200; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 184; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ((unpack('V', $__astroPHP_M, $t10)[1]) >= $l1);
if ($t12) { break 1; }
$t13 = $l0 + 180; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = ((((unpack('V', $__astroPHP_M, $t13)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = $l2; $t16 = (ord($__astroPHP_M[$t14])) | 2; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 204; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ord($__astroPHP_M[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 200; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l0 + 204; $t22 = 257; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255);
do {
do {
do {
do {
$t23 = $l0 + 60; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0 + 56; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l3 >= $l1);
if ($t25) { break 1; }
$l2 = $l1;
break 2;
} while (false);
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l1;
$l5 = ($l4 + 32) & 0xFFFFFFFF;
$l1 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l1;
$l1 = ($l4 + $l2) & 0xFFFFFFFF;
$t26 = $l1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (ord($__astroPHP_M[$t26])) + 1095104; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ord($__astroPHP_M[$t27]);
if ($t28) { break 2; }
$t29 = (($l1 + 1) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (ord($__astroPHP_M[$t29])) + 1095104; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ord($__astroPHP_M[$t30]);
if ($t31) { break 5; }
$t32 = (($l1 + 2) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (ord($__astroPHP_M[$t32])) + 1095104; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ord($__astroPHP_M[$t33]);
if ($t34) { break 4; }
$t35 = (($l1 + 3) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (ord($__astroPHP_M[$t35])) + 1095104; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = ord($__astroPHP_M[$t36]);
if ($t37) { break 3; }
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l1 = $l2;
$t38 = ($l2 === 32);
if ($t38) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l4;
$l2 = $l2;
break 7;
} while (false);
$l1 = $l4;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l1 = $l4;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l1 = $l4;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l2 = $l5;
$l1 = $l5;
$t39 = ($l3 >= $l5);
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$l1 = $l2;
$t40 = $l0 + 52; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l1 !== $l3);
if ($t41) { break 1; }
$l1 = $l3;
break 3;
} while (false);
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t42 = (($l1 + $l2) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = (ord($__astroPHP_M[$t42])) + 1095104; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ord($__astroPHP_M[$t43]);
if ($t44) { break 2; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l4;
$t45 = ((($l1 + $l4) & 0xFFFFFFFF) !== $l3);
if ($t45) { continue 1; }
break;
}
$l1 = $l3;
break 3;
} while (false);
$l1 = $l1;
$l2 = $l2;
} while (false);
$l1 = ($l1 + $l2) & 0xFFFFFFFF;
} while (false);
$t46 = $l0 + 56; $t47 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
