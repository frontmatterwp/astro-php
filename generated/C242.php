<?php
namespace AstroPHP\Internal\Generated;
final class C242 {
public static function f242($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 160; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$l2 = 2147483648;
break 2;
} while (false);
C231::f231($l1, ($l0 + 152) & 0xFFFFFFFF);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$t4 = $l0 + 312; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l10 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 312; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 20; $t8 = $l9; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 16; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 296; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 56; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 48; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l0 + 72; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 8; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l0 + 328; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 76; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 548; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 72; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 206; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 36; $t31 = (ord($__astroPHP_M[$t29]) | (ord($__astroPHP_M[$t29 + 1]) << 8)); if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$t32 = $l0 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 32; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 28; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 64; $t39 = $l10; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$l3 = ($l0 + 312) & 0xFFFFFFFF;
$t40 = $l0 + 553; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l2 = ord($__astroPHP_M[$t40]);
do {
$t41 = C243::f243($l0);
$t42 = $t41;
if ($t42) { break 1; }
C138::f138($l0);
} while (false);
do {
do {
$t43 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l4 === 0);
if ($t44) { break 1; }
$t45 = $l0 + 553; $t46 = $l2; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 64; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 68; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 76; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 72; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 48; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l9 = unpack('P', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 56; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l10 = unpack('P', $__astroPHP_M, $t52)[1];
C207::f207($l0, $l1);
$t53 = $l0 + 296; $t54 = $l10; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l0 + 288; $t56 = $l9; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l0 + 548; $t58 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
do {
$t59 = $l0 + 328; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l8 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l8 < $l7);
if ($t60) { break 1; }
$t61 = $l0 + 328; $t62 = $l7; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = ($l8 === $l7);
if ($t63) { break 1; }
$t64 = $l0 + 324; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l2 = ((unpack('V', $__astroPHP_M, $t64)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l8 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l8;
$t65 = $l8;
if ($t65) { continue 1; }
break;
}
} while (false);
do {
$t66 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ((unpack('V', $__astroPHP_M, $t66)[1]) === 0);
if ($t67) { break 1; }
C208::f208($l3);
} while (false);
$t68 = $l0 + 316; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 312; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 2;
} while (false);
do {
$t72 = $l1 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = (__s32((unpack('V', $__astroPHP_M, $t72)[1])) < __s32(2147483650));
if ($t73) { break 1; }
$l8 = ($l1 + 16) & 0xFFFFFFFF;
do {
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l2 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l2 === 0);
if ($t75) { break 1; }
$t76 = $l1 + 20; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l0 = unpack('V', $__astroPHP_M, $t76)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
C208::f208($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l7 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l7;
$t77 = $l7;
if ($t77) { continue 1; }
break;
}
} while (false);
C112::f112($l8, 4, 4);
} while (false);
$t78 = $l1 + 64; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ((unpack('V', $__astroPHP_M, $t78)[1]) === 0);
if ($t79) { break 1; }
C208::f208(($l1 + 64) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l4 === 0));
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
