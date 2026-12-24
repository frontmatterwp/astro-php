<?php
namespace AstroPHP\Internal\Generated;
final class C234 {
public static function f234($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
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
$l4 = ord($__astroPHP_M[$t40]);
C235::f235(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t41 = $l2 + 108; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ((unpack('V', $__astroPHP_M, $t41)[1]) !== 11);
if ($t42) { break 1; }
$t43 = $l2 + 104; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l3; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = (($l3 + 3) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = ((((unpack('P', $__astroPHP_M, $t44)[1]) ^ 7166760226508402531) | ((unpack('P', $__astroPHP_M, $t45)[1]) ^ 8245937413259687027)) !== 0);
if ($t46) { break 1; }
do {
do {
$t47 = $l1 + 544; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l5 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l6 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l7 >= 32);
if ($t50) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t51 = $l6; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l7 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = $l6 + 16; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l3 = $l7;
} while (false);
$l6 = $l3;
$l3 = $l6;
do {
$t55 = $l6;
if ($t55) { break 1; }
$t56 = C1786::f1786($l5, 4, 32);
$l3 = $t56;
} while (false);
$l3 = $l3;
$t57 = ($l3 === 0);
if ($t57) { break 3; }
$t58 = $l2 + 96; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l9 = unpack('P', $__astroPHP_M, $t58)[1];
$t59 = $l2 + 104; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l10 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l2 + 112; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l11 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l2 + 120; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 24; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l3 + 16; $t65 = $l11; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l3 + 8; $t67 = $l10; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l3; $t69 = $l9; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$l6 = 5;
$l3 = $l3;
break 2;
} while (false);
C138::f138($l1);
$t70 = $l1 + 544; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t70)[1]);
$t71 = $l2 + 8; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$l6 = ord($__astroPHP_M[$t71]);
$t72 = $l2 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l3 = unpack('V', $__astroPHP_M, $t72)[1];
} while (false);
$l5 = $l3;
$l8 = $l6;
do {
do {
$l7 = ($l1 + 312) & 0xFFFFFFFF;
$t73 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ((unpack('V', $__astroPHP_M, $t73)[1]) === 0);
if ($t74) { break 1; }
$t75 = $l1 + 553; $t76 = $l4; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$t77 = $l2 + 80; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l5 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l2 + 84; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l8 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l2 + 92; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l6 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l2 + 88; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l3 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 64; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l9 = unpack('P', $__astroPHP_M, $t81)[1];
$t82 = $l2 + 72; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l10 = unpack('P', $__astroPHP_M, $t82)[1];
C207::f207($l1, ($l2 + 16) & 0xFFFFFFFF);
$t83 = $l1 + 296; $t84 = $l10; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l1 + 288; $t86 = $l9; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l1 + 548; $t88 = $l3; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
do {
$t89 = $l1 + 328; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = ($l4 < $l6);
if ($t90) { break 1; }
$t91 = $l1 + 328; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = ($l4 === $l6);
if ($t93) { break 1; }
$t94 = $l1 + 324; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l3 = ((unpack('V', $__astroPHP_M, $t94)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l4 - $l6) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l4 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = $l4;
$t95 = $l4;
if ($t95) { continue 1; }
break;
}
} while (false);
do {
$t96 = $l7; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ((unpack('V', $__astroPHP_M, $t96)[1]) === 0);
if ($t97) { break 1; }
C208::f208($l7);
} while (false);
$t98 = $l1 + 316; $t99 = $l8; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l1 + 312; $t101 = $l5; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$l3 = 255;
break 2;
} while (false);
do {
$t102 = $l2 + 32; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = (__s32((unpack('V', $__astroPHP_M, $t102)[1])) < __s32(2147483650));
if ($t103) { break 1; }
$l4 = ($l2 + 32) & 0xFFFFFFFF;
do {
$t104 = $l2 + 40; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l3 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = ($l3 === 0);
if ($t105) { break 1; }
$t106 = $l2 + 36; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l1 = unpack('V', $__astroPHP_M, $t106)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l6 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l6;
$t107 = $l6;
if ($t107) { continue 1; }
break;
}
} while (false);
C112::f112($l4, 4, 4);
} while (false);
do {
$t108 = $l2 + 80; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ((unpack('V', $__astroPHP_M, $t108)[1]) === 0);
if ($t109) { break 1; }
C208::f208(($l2 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = $l5;
$l3 = $l8;
} while (false);
$t110 = $l0 + 4; $t111 = $l1; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = $l3; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
