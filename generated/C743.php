<?php
namespace AstroPHP\Internal\Generated;
final class C743 {
public static function f743($l0, $l1) {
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
$l11 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 312; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l10 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 72; $t5 = $l10; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l11 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 64; $t8 = $l11; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 24; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 16; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 92; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 88; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 206; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 52; $t23 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8)); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l1 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 48; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 44; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 160; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 36; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 32; $t34 = ($l3) ? 2147483649 : 2147483648; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 80; $t36 = $l9; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l3 = ($l11 & 0xFFFFFFFF);
do {
$t37 = (((((($l10 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t37) { break 1; }
$t38 = $l1 + 298; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (((ord($__astroPHP_M[$t38])) & 1) === 0);
if ($t39) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t40 = $l1 + 292; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t43 = $l2 + 96; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l11 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l2 + 104; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l9 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 296; $t46 = $l9; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 288; $t48 = $l11; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
do {
do {
do {
do {
$t49 = (((($l9 & 0xFFFFFFFF)) & 255) + 4294967195) & 0xFFFFFFFF;
if ($t49 === 0) { break 2; } elseif ($t49 === 1) { break 1; } elseif ($t49 === 2) { break 1; } elseif ($t49 === 3) { break 1; } elseif ($t49 === 4) { break 1; } elseif ($t49 === 5) { break 1; } elseif ($t49 === 6) { break 1; } elseif ($t49 === 7) { break 1; } elseif ($t49 === 8) { break 1; } elseif ($t49 === 9) { break 2; } else { break 1; }
} while (false);
$t50 = $l1 + 553; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
C677::f677($l2, $l1, $l3, (ord($__astroPHP_M[$t50])) >> (7 & 31));
$t51 = $l2 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l5 = ord($__astroPHP_M[$t52]);
do {
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = (__s32((unpack('V', $__astroPHP_M, $t53)[1])) < __s32(2147483650));
if ($t54) { break 1; }
$l6 = ($l2 + 32) & 0xFFFFFFFF;
do {
$t55 = $l2 + 40; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l3 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l3 === 0);
if ($t56) { break 1; }
$t57 = $l2 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l1 = unpack('V', $__astroPHP_M, $t57)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l7;
$t58 = $l7;
if ($t58) { continue 1; }
break;
}
} while (false);
C112::f112($l6, 4, 4);
} while (false);
$t59 = $l2 + 80; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ((unpack('V', $__astroPHP_M, $t59)[1]) === 0);
if ($t60) { break 2; }
C208::f208(($l2 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = ($l1 + 312) & 0xFFFFFFFF;
$t61 = $l2 + 84; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l6 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l2 + 80; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l8 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l2 + 92; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l7 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l2 + 88; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l2 + 64; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$l11 = unpack('P', $__astroPHP_M, $t65)[1];
$t66 = $l2 + 72; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$l9 = unpack('P', $__astroPHP_M, $t66)[1];
C207::f207($l1, ($l2 + 16) & 0xFFFFFFFF);
$t67 = $l1 + 296; $t68 = $l9; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l1 + 288; $t70 = $l11; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 548; $t72 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
do {
$t73 = $l1 + 328; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l4 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l4 < $l7);
if ($t74) { break 1; }
$t75 = $l1 + 328; $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = ($l4 === $l7);
if ($t77) { break 1; }
$t78 = $l1 + 324; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l3 = ((unpack('V', $__astroPHP_M, $t78)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l4 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l4;
$t79 = $l4;
if ($t79) { continue 1; }
break;
}
} while (false);
do {
$t80 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ((unpack('V', $__astroPHP_M, $t80)[1]) === 0);
if ($t81) { break 1; }
C208::f208($l5);
} while (false);
$t82 = $l1 + 316; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 312; $t85 = $l8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
C736::f736(($l2 + 8) & 0xFFFFFFFF, $l1);
$t86 = $l2 + 8; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$l1 = ord($__astroPHP_M[$t86]);
$t87 = $l2 + 12; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = unpack('V', $__astroPHP_M, $t87)[1];
break 2;
} while (false);
$l1 = $l5;
$l3 = $l4;
} while (false);
$t88 = $l0 + 4; $t89 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0; $t91 = $l1; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
