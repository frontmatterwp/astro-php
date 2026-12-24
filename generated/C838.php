<?php
namespace AstroPHP\Internal\Generated;
final class C838 {
public static function f838($l0) {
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
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l2 = 152;
break 2;
} while (false);
$l1 = $l1;
$l3 = 152;
$l4 = 152;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l3 = $l3;
do {
do {
do {
$l1 = $l1;
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
$t4 = (($l5 & 248) === 48);
if ($t4) { break 1; }
$t5 = (($l5 & 254) === 56);
if ($t5) { break 2; }
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
$t7 = ($l5 === 46);
if ($t7) { break 5; }
$t8 = ($l5 === 101);
if ($t8) { break 6; }
$l2 = $l3;
break 7;
} while (false);
do {
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (__s32((__s8_32(ord($__astroPHP_M[$t9])))) > __s32(4294967295));
if ($t10) { break 1; }
$t11 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t12 = $l0 + 56; $t13 = ($l1 + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$l4 = $l4;
$l3 = $l3;
break 2;
} while (false);
do {
$t14 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967295));
if ($t15) { break 1; }
$t16 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$l4 = 149;
$l3 = 149;
break 2;
} while (false);
$t17 = $l0 + 56; $t18 = ($l1 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l4 = 149;
$l3 = 149;
} while (false);
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$l1 = $l5;
$l2 = $l3;
$l3 = $l2;
$l4 = $l4;
$l2 = $l2;
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l5 !== (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l3;
$t22 = (($l4 & 255) !== 149);
if ($t22) { break 2; }
do {
do {
$t23 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) > __s32(4294967295));
if ($t24) { break 1; }
$t25 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t26 = $l0 + 56; $t27 = ($l1 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
$t28 = $l0 + 56; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l1 === (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
$t31 = $l1; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (((((ord($__astroPHP_M[$t31])) + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t32) { break 1; }
$t33 = $l0 + 56; $t34 = ($l1 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C839::f839($l0);
} while (false);
do {
$t35 = $l0 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l0 + 52; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l1 === (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l1; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l3 = ord($__astroPHP_M[$t38]);
$t39 = (($l3 | 32) !== 101);
if ($t39) { break 1; }
do {
do {
$t40 = (__s32((__s8_32($l3 & 255))) > __s32(4294967295));
if ($t40) { break 1; }
$t41 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t42 = $l0 + 56; $t43 = ($l1 + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$t44 = C837::f837($l0);
} while (false);
$t45 = C836::f836($l0, 150);
$s0 = $t45;
return $s0;
} while (false);
$l2 = $l3;
$t46 = (($l4 & 255) !== 149);
if ($t46) { break 1; }
do {
do {
$t47 = $l1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = (__s32((__s8_32(ord($__astroPHP_M[$t47])))) > __s32(4294967295));
if ($t48) { break 1; }
$t49 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t50 = $l0 + 56; $t51 = ($l1 + 1) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$t52 = C837::f837($l0);
$s0 = $t52;
return $s0;
} while (false);
$t53 = C836::f836($l0, $l2);
return $t53;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
