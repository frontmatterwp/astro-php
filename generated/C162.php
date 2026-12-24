<?php
namespace AstroPHP\Internal\Generated;
final class C162 {
public static function f162($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C165::f165($l3, $l1, 0, $l2);
do {
do {
$t0 = $l3 + 84; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 2);
if ($t1) { break 1; }
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 88; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 96; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 104; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l3 + 32; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 112; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l3 + 40; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 120; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 44; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 128; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l3 + 52; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l3 + 136; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 60; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l3 + 144; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 68; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l3 + 152; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
do {
do {
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 >= 80);
if ($t32) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l5 = (($l5 + 4294967216) & 0xFFFFFFFF) & 4294967292;
$t33 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l5 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
$t35 = $l2 + 16; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l1 = $l5;
} while (false);
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l3 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l3 + 76; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l7 = ord($__astroPHP_M[$t39]);
$l2 = $l1;
$l1 = $l2;
do {
$t40 = $l2;
if ($t40) { break 1; }
$t41 = C1786::f1786($l4, 4, 80);
$l1 = $t41;
} while (false);
$l1 = $l1;
$t42 = ($l1 === 0);
if ($t42) { break 2; }
$t43 = $l1 + 4; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 88; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 8; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l3 + 96; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 16; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l3 + 104; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 24; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l3 + 112; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 32; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l3 + 120; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l1 + 40; $t61 = unpack('V', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 128; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 44; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l3 + 136; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 52; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l3 + 144; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l1 + 60; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l3 + 152; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 68; $t73 = unpack('V', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 76; $t75 = $l7; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l1 + 72; $t77 = 4294967295; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 4; $t79 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = 0; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$__astroPHP_G0 = ($l3 + 160) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1078912, 40, 1080408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
