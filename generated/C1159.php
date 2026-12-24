<?php
namespace AstroPHP\Internal\Generated;
final class C1159 {
public static function f1159($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l0 !== (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t4 = $l1 + 8; $t5 = ($l0 + 1) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) + $l0) & 0xFFFFFFFF); $t8 = 123; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
} while (false);
$t9 = $l2 + 4; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l2; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1111168);
$l1 = ($l3 + 48) & 0xFFFFFFFF;
do {
do {
do {
do {
$t13 = $l3 + 44; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ord($__astroPHP_M[$t13]);
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 1; } else { break 2; }
} while (false);
C1160::f1160($l2, 1111008, 2, ($l3 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C1160::f1160($l2, 1111008, 2, ($l3 + 8) & 0xFFFFFFFF);
C1161::f1161($l2, 1111176, 4, $l1);
break 2;
} while (false);
C114::f114(($l2 + 20) & 0xFFFFFFFF, 4, 0, 4, 4);
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
do {
do {
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) === 1);
if ($t17) { break 1; }
$t18 = $l2 + 16; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 28; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 12; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 8; $t24 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 8; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) === 1);
if ($t26) { break 2; }
$t27 = $l2 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (unpack('V', $__astroPHP_M, $t27)[1]); $t29 = ($l3 + 12) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 16; $t31 = 1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l0 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t32 = $l0; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) === 1);
if ($t34) { break 4; }
$l4 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l0 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l0 !== (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
C201::f201(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t38 = $l2 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (((unpack('V', $__astroPHP_M, $t38)[1]) + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t40 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l4 = ($l0 + 1) & 0xFFFFFFFF;
$t41 = $l2 + 16; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l5 = ($l1 + 48) & 0xFFFFFFFF;
$l0 = $l5;
$t43 = $l1 + 44; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l1 = ord($__astroPHP_M[$t43]);
$t44 = ($l1 === 0);
if ($t44) { continue 1; }
break;
}
do {
$t45 = ($l1 !== 2);
if ($t45) { break 1; }
$t46 = $l2 + 24; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 20; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C1162::f1162($l2, 1111008, 2, ($l2 + 20) & 0xFFFFFFFF);
break 5;
} while (false);
$t51 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 24; $t53 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l2 + 20; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C1162::f1162($l2, 1111008, 2, ($l2 + 20) & 0xFFFFFFFF);
C1163::f1163($l2, 1111176, 4, $l1);
break 4;
} while (false);
$t57 = $l2 + 28; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
C1851::f1851($l0, unpack('V', $__astroPHP_M, $t57)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1111180, 40, 1111236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1111180, 40, 1111220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C112::f112(($l2 + 8) & 0xFFFFFFFF, 4, 4);
} while (false);
C1164::f1164($l2, 1111252, 4, ($l3 + 60) & 0xFFFFFFFF);
C1142::f1142($l2, 1111256, 7, ($l3 + 61) & 0xFFFFFFFF);
C1142::f1142($l2, 1111263, 6, 1059993);
$t58 = $l3; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l2 + 20; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
C1143::f1143($l2, 1116211, 5, ($l2 + 20) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 20) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t61 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = (unpack('V', $__astroPHP_M, $t61)[1]) + 52; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) !== 1);
if ($t63) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 20) & 0xFFFFFFFF);
} while (false);
do {
do {
$t64 = $l2; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l1 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l1 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l0 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l0 !== (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
C1804::f1804($l1, 125);
break 2;
} while (false);
$t68 = $l1 + 8; $t69 = ($l0 + 1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = (((unpack('V', $__astroPHP_M, $t70)[1]) + $l0) & 0xFFFFFFFF); $t72 = 125; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
