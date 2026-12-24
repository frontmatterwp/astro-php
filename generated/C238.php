<?php
namespace AstroPHP\Internal\Generated;
final class C238 {
public static function f238($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 160; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$l3 = 2147483648;
break 2;
} while (false);
C231::f231(($l2 + 16) & 0xFFFFFFFF, ($l1 + 152) & 0xFFFFFFFF);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$t4 = $l1 + 312; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l10 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 312; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 36; $t8 = $l9; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 32; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l2 + 72; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 64; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 72; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 24; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 16; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 328; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 92; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 88; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 206; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 52; $t31 = (ord($__astroPHP_M[$t29]) | (ord($__astroPHP_M[$t29 + 1]) << 8)); if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$t32 = $l1 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 48; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l2 + 44; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 80; $t39 = $l10; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 553; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l3 = ord($__astroPHP_M[$t40]);
C239::f239(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t41 = $l1 + 312; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ((unpack('V', $__astroPHP_M, $t41)[1]) === 0);
if ($t42) { break 1; }
$l4 = ($l1 + 312) & 0xFFFFFFFF;
$t43 = $l1 + 553; $t44 = $l3; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l2 + 80; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l5 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 84; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l6 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 92; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 88; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l3 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l2 + 64; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l9 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l2 + 72; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l10 = unpack('P', $__astroPHP_M, $t50)[1];
C207::f207($l1, ($l2 + 16) & 0xFFFFFFFF);
$t51 = $l1 + 296; $t52 = $l10; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l9; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l1 + 548; $t56 = $l3; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
do {
$t57 = $l1 + 328; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l8 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l8 < $l7);
if ($t58) { break 1; }
$t59 = $l1 + 328; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = ($l8 === $l7);
if ($t61) { break 1; }
$t62 = $l1 + 324; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l3 = ((unpack('V', $__astroPHP_M, $t62)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l8 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l8;
$t63 = $l8;
if ($t63) { continue 1; }
break;
}
} while (false);
do {
$t64 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ((unpack('V', $__astroPHP_M, $t64)[1]) === 0);
if ($t65) { break 1; }
C208::f208($l4);
} while (false);
$t66 = $l1 + 316; $t67 = $l6; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 312; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l3 = 255;
break 2;
} while (false);
$t70 = $l2 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l8 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l2 + 8; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$l4 = ord($__astroPHP_M[$t71]);
do {
$t72 = $l2 + 32; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = (__s32((unpack('V', $__astroPHP_M, $t72)[1])) < __s32(2147483650));
if ($t73) { break 1; }
$l5 = ($l2 + 32) & 0xFFFFFFFF;
do {
$t74 = $l2 + 40; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l3 === 0);
if ($t75) { break 1; }
$t76 = $l2 + 36; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l1 = unpack('V', $__astroPHP_M, $t76)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l7;
$t77 = $l7;
if ($t77) { continue 1; }
break;
}
} while (false);
C112::f112($l5, 4, 4);
} while (false);
do {
$t78 = $l2 + 80; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ((unpack('V', $__astroPHP_M, $t78)[1]) === 0);
if ($t79) { break 1; }
C208::f208(($l2 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = $l8;
$l3 = $l4;
} while (false);
$t80 = $l0 + 4; $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = $l3; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
