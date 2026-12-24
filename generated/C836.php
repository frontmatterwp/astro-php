<?php
namespace AstroPHP\Internal\Generated;
final class C836 {
public static function f836($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
do {
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l3 = __s8_32(ord($__astroPHP_M[$t5]));
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = C296::f296(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t7;
break 2;
} while (false);
$l3 = $l3;
} while (false);
do {
do {
$l3 = $l3;
$t8 = ($l3 < 128);
if ($t8) { break 1; }
$t9 = ((($l3 > 261631)) ? 1059993 : ((($l3 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((((ord($__astroPHP_M[$t9])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l3 = (ord($__astroPHP_M[$t10])) >> (($l3 & 7) & 31);
break 2;
} while (false);
$t11 = $l3 + 1128640; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ord($__astroPHP_M[$t11]);
} while (false);
$l1 = $l1;
$t12 = $l3 & 1;
if ($t12) { break 2; }
break 3;
} while (false);
$l1 = $l1;
$t13 = $l3 + 1128640; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (((ord($__astroPHP_M[$t13])) & 2) === 0);
if ($t14) { break 2; }
} while (false);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = ($l2 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF;
do {
do {
$t16 = $l2; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (__s32((__s8_32(ord($__astroPHP_M[$t16])))) > __s32(4294967295));
if ($t17) { break 1; }
$t18 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t19 = $l0 + 56; $t20 = ($l2 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = 4294967295;
do {
$t21 = $l0 + 56; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l0 + 52; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = (int)(($l2 === (unpack('V', $__astroPHP_M, $t22)[1])));
$t23 = $l3;
if ($t23) { break 1; }
do {
$t24 = $l2; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l1 = __s8_32(ord($__astroPHP_M[$t24]));
$t25 = (__s32($l1) > __s32(4294967295));
if ($t25) { break 1; }
$t26 = C296::f296(($l0 + 48) & 0xFFFFFFFF);
$l1 = $t26;
break 2;
} while (false);
$l1 = $l1;
} while (false);
$l1 = $l1;
$t27 = ($l1 === 4294967295);
if ($t27) { break 2; }
do {
do {
$t28 = ($l1 < 128);
if ($t28) { break 1; }
$t29 = ((($l1 > 261631)) ? 1059993 : ((($l1 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (((((ord($__astroPHP_M[$t29])) << (5 & 31)) & 0xFFFFFFFF) + (($l1 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l1 = (ord($__astroPHP_M[$t30])) >> (($l1 & 7) & 31);
break 2;
} while (false);
$t31 = $l1 + 1128640; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l1 = ord($__astroPHP_M[$t31]);
} while (false);
$t32 = (($l1 & 1) === 0);
if ($t32) { break 2; }
do {
$t33 = $l3;
if ($t33) { break 1; }
do {
$t34 = $l2; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (__s32((__s8_32(ord($__astroPHP_M[$t34])))) > __s32(4294967295));
if ($t35) { break 1; }
$t36 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
continue 3;
} while (false);
$t37 = $l0 + 56; $t38 = ($l2 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = $l0 + 48; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = C834::f834($l4, ($l2 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF);
$l2 = $t40;
do {
$t41 = $l0 + 160; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 152; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l1 !== (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t44 = $l0 + 156; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = (((unpack('V', $__astroPHP_M, $t44)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 160; $t48 = ($l1 + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 52; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 56; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
