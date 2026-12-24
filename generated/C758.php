<?php
namespace AstroPHP\Internal\Generated;
final class C758 {
public static function f758($l0) {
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
$l1 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
C537::f537(($l1 + 20) & 0xFFFFFFFF, $l0);
do {
do {
$t1 = $l0 + 160; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = unpack('V', $__astroPHP_M, $t1)[1];
if ($t2) { break 1; }
$l2 = 2147483648;
break 2;
} while (false);
C231::f231(($l1 + 48) & 0xFFFFFFFF, ($l0 + 152) & 0xFFFFFFFF);
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l9 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 48; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
} while (false);
$t5 = $l0 + 312; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l10 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 312; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 68; $t9 = $l9; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 64; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 296; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 104; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 288; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 96; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 72; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 56; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 64; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 48; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 328; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 124; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 548; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 120; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 206; if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 84; $t32 = (ord($__astroPHP_M[$t30]) | (ord($__astroPHP_M[$t30 + 1]) << 8)); if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255);
$t33 = $l0 + 36; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 80; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 56; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 76; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 112; $t40 = $l10; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0 + 553; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l2 = ord($__astroPHP_M[$t41]);
C233::f233(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t42 = $l0 + 312; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 0);
if ($t43) { break 1; }
$l3 = ($l0 + 312) & 0xFFFFFFFF;
$t44 = $l0 + 553; $t45 = $l2; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l1 + 112; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l4 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 116; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 124; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 120; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l2 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 96; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l9 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 104; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l10 = unpack('P', $__astroPHP_M, $t51)[1];
C207::f207($l0, ($l1 + 48) & 0xFFFFFFFF);
$t52 = $l0 + 296; $t53 = $l10; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l0 + 288; $t55 = $l9; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l0 + 548; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
do {
$t58 = $l0 + 328; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l7 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l7 < $l6);
if ($t59) { break 1; }
$t60 = $l0 + 328; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = ($l7 === $l6);
if ($t62) { break 1; }
$t63 = $l0 + 324; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l2 = ((unpack('V', $__astroPHP_M, $t63)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l7 - $l6) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = $l7;
$t64 = $l7;
if ($t64) { continue 1; }
break;
}
} while (false);
do {
$t65 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ((unpack('V', $__astroPHP_M, $t65)[1]) === 0);
if ($t66) { break 1; }
C208::f208($l3);
} while (false);
$t67 = $l0 + 316; $t68 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 312; $t70 = $l4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l2 = 254;
break 2;
} while (false);
$t71 = $l1 + 12; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l3 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 8; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$l4 = ord($__astroPHP_M[$t72]);
do {
$t73 = $l1 + 64; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = (__s32((unpack('V', $__astroPHP_M, $t73)[1])) < __s32(2147483650));
if ($t74) { break 1; }
$l5 = ($l1 + 64) & 0xFFFFFFFF;
do {
$t75 = $l1 + 72; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l6 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l6 === 0);
if ($t76) { break 1; }
$t77 = $l1 + 68; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l2 = unpack('V', $__astroPHP_M, $t77)[1];
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = $l7;
$t78 = $l7;
if ($t78) { continue 1; }
break;
}
} while (false);
C112::f112($l5, 4, 4);
} while (false);
do {
$t79 = $l1 + 112; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = ((unpack('V', $__astroPHP_M, $t79)[1]) === 0);
if ($t80) { break 1; }
C208::f208(($l1 + 112) & 0xFFFFFFFF);
} while (false);
$l6 = $l3;
$l2 = $l4;
} while (false);
$l2 = $l2;
$l7 = $l6;
$t81 = $l0 + 548; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l3 = unpack('V', $__astroPHP_M, $t81)[1];
do {
do {
$t82 = $l0 + 544; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l5 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l5 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l6 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l6 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l4 >= 60);
if ($t85) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l4 = (($l4 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t86 = $l6; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l4 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
$t88 = $l6 + 16; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l0 = $l4;
} while (false);
$l6 = $l0;
$l0 = $l6;
do {
$t90 = $l6;
if ($t90) { break 1; }
$t91 = C1786::f1786($l5, 4, 60);
$l0 = $t91;
} while (false);
do {
$l0 = $l0;
$t92 = $l0;
if ($t92) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t93 = $l0 + 4; $t94 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = $l8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 58; $t98 = 0; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l0 + 56; $t100 = 0; if ($t99 < 0 || $t99 + 2 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255);
$t101 = $l0 + 48; $t102 = -4294967296; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l0 + 44; $t104 = 255; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l1 + 20; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$t106 = $l0 + 8; $t107 = unpack('P', $__astroPHP_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l1 + 28; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
$t109 = $l0 + 16; $t110 = unpack('P', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
$t111 = $l1 + 36; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$t112 = $l0 + 24; $t113 = unpack('P', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = $l1 + 44; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l0 + 32; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$l6 = (int)((($l2 & 255) === 254));
$t117 = $l0 + 40; $t118 = ($l6) ? 0 : $l7; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 36; $t120 = ($l6) ? 4294967295 : $l2; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
$__astroPHP_G0 = ($l1 + 128) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
