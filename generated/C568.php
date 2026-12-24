<?php
namespace AstroPHP\Internal\Generated;
final class C568 {
public static function f568($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__astroPHP_G0 - 240) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 56; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 48; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 60; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = (($l3 & 255) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } else { break 1; }
} while (false);
C1871::f1871(1082432, 223, 1082544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
$t8 = C153::f153(($l5 + 48) & 0xFFFFFFFF, 0, 1);
$l6 = $t8 & 255;
$t9 = ($l6 === 2);
if ($t9) { break 2; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 2;
$t10 = C153::f153(($l5 + 48) & 0xFFFFFFFF, 0, 1);
$l6 = $t10 & 255;
$t11 = ($l6 !== 2);
if ($t11) { break 2; }
} while (false);
$t12 = $l5 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t12)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t14 = $l7 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l5 + 52; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l12 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = (((($l12 & 0xFFFFFFFF)) & 255) !== 107);
if ($t21) { break 5; }
$l8 = ($l5 + 128) & 0xFFFFFFFF;
$l9 = ($l5 + 80) & 0xFFFFFFFF;
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l13 = unpack('P', $__astroPHP_M, $t22)[1];
$l12 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 312; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l14 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 312; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 136; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 72; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l5 + 72; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 64; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l5 + 64; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l1 + 328; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l5 + 140; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 206; if ($t38 < 0 || $t38 + 2 > $__astroPHP_N) __oob($t38);
$t39 = $l5 + 100; $t40 = (ord($__astroPHP_M[$t38]) | (ord($__astroPHP_M[$t38 + 1]) << 8)); if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255);
$t41 = $l1 + 36; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l5 + 96; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 56; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l5 + 92; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 160; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l5 + 84; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 128; $t51 = $l14; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$l13 = $l13;
$t52 = $l5 + 112; $t53 = $l13; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l5 + 120; $t55 = $l12; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l5 + 80; $t57 = ($l4) ? 2147483649 : 2147483648; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 292; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l1 + 548; $t60 = unpack('V', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C151::f151(($l5 + 160) & 0xFFFFFFFF, $l1);
$t61 = $l5 + 160; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l12 = unpack('P', $__astroPHP_M, $t61)[1];
$t62 = $l5 + 168; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$l14 = unpack('P', $__astroPHP_M, $t62)[1];
$t63 = $l1 + 296; $t64 = $l14; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l1 + 288; $t66 = $l12; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$l4 = ($l13 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$l6 = ($l14 & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t67 = ($l7 === 130);
if ($t67) { break 1; }
$t68 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t68) { break 2; }
do {
$t69 = ($l7 !== 96);
if ($t69) { break 1; }
C916::f916(($l5 + 40) & 0xFFFFFFFF, $l1, $l4);
$t70 = $l5 + 40; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$l6 = ord($__astroPHP_M[$t70]);
$t71 = ($l6 !== 255);
if ($t71) { break 4; }
} while (false);
__copy($__astroPHP_M, ($l5 + 160) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, 80);
$t72 = $l5 + 228; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l8 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l5 + 224; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l9 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l5 + 236; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l5 + 232; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l5 + 208; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$l13 = unpack('P', $__astroPHP_M, $t76)[1];
$t77 = $l5 + 216; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$l12 = unpack('P', $__astroPHP_M, $t77)[1];
C207::f207($l1, ($l5 + 160) & 0xFFFFFFFF);
$t78 = $l1 + 296; $t79 = $l12; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1 + 288; $t81 = $l13; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l1 + 548; $t83 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$l7 = ($l1 + 312) & 0xFFFFFFFF;
do {
$t84 = $l1 + 328; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l6 < $l4);
if ($t85) { break 1; }
$t86 = $l1 + 328; $t87 = $l4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = ($l6 === $l4);
if ($t88) { break 1; }
$t89 = $l1 + 324; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l3 = ((unpack('V', $__astroPHP_M, $t89)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l6 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l6;
$t90 = $l6;
if ($t90) { continue 1; }
break;
}
} while (false);
do {
$t91 = $l7; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ((unpack('V', $__astroPHP_M, $t91)[1]) === 0);
if ($t92) { break 1; }
C208::f208($l7);
} while (false);
$t93 = $l1 + 316; $t94 = $l8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 312; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 12;
} while (false);
C920::f920($l1, ($l5 + 48) & 0xFFFFFFFF, $l3, $l4);
$t97 = C454::f454($l1, $l4, 0);
$l3 = $t97;
do {
$t98 = $l5 + 52; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l5 + 56; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l4 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) !== $l4);
if ($t100) { break 1; }
$t101 = C153::f153(($l5 + 48) & 0xFFFFFFFF, $l4, 1);
$l4 = $t101 & 255;
$t102 = ($l4 !== 2);
if ($t102) { break 9; }
} while (false);
$t103 = $l5 + 48; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l5 + 52; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = unpack('V', $__astroPHP_M, $t104)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t103)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t105 = $l6 + 4; $t106 = $l3; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l6; $t108 = 2; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = $l5 + 52; $t110 = ($l4 + 1) & 0xFFFFFFFF; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 5;
} while (false);
C920::f920($l1, ($l5 + 48) & 0xFFFFFFFF, $l3, $l4);
do {
$t111 = $l1 + 288; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$l13 = unpack('P', $__astroPHP_M, $t111)[1];
$l3 = ($l13 & 0xFFFFFFFF);
$t112 = ((((((__shru64($l13, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF) !== 6);
if ($t112) { break 1; }
$t113 = $l1 + 304; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l3 = ((unpack('V', $__astroPHP_M, $t113)[1]) + $l3) & 0xFFFFFFFF;
$t114 = $l3; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = (($l3 + 4) & 0xFFFFFFFF); if ($t115 < 0 || $t115 + 2 > $__astroPHP_N) __oob($t115);
$t116 = ((((unpack('V', $__astroPHP_M, $t114)[1]) ^ 1769104243) | (((ord($__astroPHP_M[$t115]) | (ord($__astroPHP_M[$t115 + 1]) << 8))) ^ 29808)) === 0);
if ($t116) { break 4; }
} while (false);
$t117 = C460::f460($l1, $l4, 0);
$l3 = $t117;
$t118 = $l5 + 52; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l5 + 56; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l4 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = ((unpack('V', $__astroPHP_M, $t118)[1]) !== $l4);
if ($t120) { break 2; }
$t121 = C153::f153(($l5 + 48) & 0xFFFFFFFF, $l4, 1);
$l4 = $t121 & 255;
$t122 = ($l4 === 2);
if ($t122) { break 2; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t123 = $l5 + 44; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l7 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l5 + 152; $t125 = $l6; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
$t126 = $l5 + 156; $t127 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C920::f920($l1, ($l5 + 48) & 0xFFFFFFFF, $l3, $l4);
C1504::f1504(($l5 + 32) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF);
$t128 = $l1 + 48; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l5 + 36; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l3 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 56; $t131 = ((unpack('V', $__astroPHP_M, $t128)[1]) + $l3) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
C151::f151(($l5 + 160) & 0xFFFFFFFF, $l1);
$t132 = $l5 + 160; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$l13 = unpack('P', $__astroPHP_M, $t132)[1];
$t133 = $l5 + 168; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l1 + 296; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l1 + 288; $t137 = $l13; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
__st64($__astroPHP_M, $t136, $t137);
$t138 = $l1 + 548; $t139 = $l3; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
do {
$t140 = $l5 + 52; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = $l5 + 56; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l3 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = ((unpack('V', $__astroPHP_M, $t140)[1]) !== $l3);
if ($t142) { break 1; }
$t143 = C153::f153(($l5 + 48) & 0xFFFFFFFF, $l3, 1);
$l3 = $t143 & 255;
$t144 = ($l3 !== 2);
if ($t144) { break 8; }
} while (false);
$t145 = $l5 + 48; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l5 + 52; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l3 = unpack('V', $__astroPHP_M, $t146)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t145)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t147 = $l4 + 4; $t148 = $l7; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l4; $t150 = $l6; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255);
$t151 = $l5 + 52; $t152 = ($l3 + 1) & 0xFFFFFFFF; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
break 3;
} while (false);
$t153 = $l5 + 48; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l5 + 52; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l4 = unpack('V', $__astroPHP_M, $t154)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t153)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t155 = $l6 + 4; $t156 = $l3; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l6; $t158 = 1; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255);
$t159 = $l5 + 52; $t160 = ($l4 + 1) & 0xFFFFFFFF; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
break 2;
} while (false);
C915::f915(($l5 + 24) & 0xFFFFFFFF, $l1, $l4, 0);
$t161 = $l5 + 28; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l3 = unpack('V', $__astroPHP_M, $t161)[1];
do {
$t162 = $l5 + 52; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = $l5 + 56; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l4 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = ((unpack('V', $__astroPHP_M, $t162)[1]) !== $l4);
if ($t164) { break 1; }
$t165 = C153::f153(($l5 + 48) & 0xFFFFFFFF, $l4, 1);
$l4 = $t165 & 255;
$t166 = ($l4 !== 2);
if ($t166) { break 7; }
} while (false);
$t167 = $l5 + 48; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = $l5 + 52; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l4 = unpack('V', $__astroPHP_M, $t168)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t167)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t169 = $l6 + 4; $t170 = $l3; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l6; $t172 = 1; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255);
$t173 = $l5 + 52; $t174 = ($l4 + 1) & 0xFFFFFFFF; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
} while (false);
do {
$t175 = $l5 + 80; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = (__s32((unpack('V', $__astroPHP_M, $t175)[1])) < __s32(2147483650));
if ($t176) { break 1; }
do {
$t177 = $l5 + 88; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l4 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = ($l4 === 0);
if ($t178) { break 1; }
$t179 = $l5 + 84; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l3 = unpack('V', $__astroPHP_M, $t179)[1];
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l6;
$t180 = $l6;
if ($t180) { continue 1; }
break;
}
} while (false);
C112::f112($l9, 4, 4);
} while (false);
do {
$t181 = $l5 + 128; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$t182 = ((unpack('V', $__astroPHP_M, $t181)[1]) === 0);
if ($t182) { break 1; }
C208::f208($l8);
} while (false);
$t183 = $l1 + 288; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$l13 = unpack('P', $__astroPHP_M, $t183)[1];
$t184 = $l1 + 296; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
$l14 = unpack('P', $__astroPHP_M, $t184)[1];
$l12 = $l14;
$t185 = (((($l14 & 0xFFFFFFFF)) & 255) === 107);
if ($t185) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t186 = $l5 + 52; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = ((unpack('V', $__astroPHP_M, $t186)[1]) !== 1);
if ($t187) { break 1; }
$t188 = $l5 + 52; $t189 = 0; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$l3 = 32;
$t190 = $l5 + 48; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$l4 = unpack('V', $__astroPHP_M, $t190)[1];
$t191 = $l4 + 4; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$l6 = unpack('V', $__astroPHP_M, $t191)[1];
$l1 = $l6;
$t192 = $l4; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$t193 = ((ord($__astroPHP_M[$t192])) + 4294967295) & 0xFFFFFFFF;
if ($t193 === 0) { break 4; } elseif ($t193 === 1) { break 3; } else { break 2; }
} while (false);
$t194 = $l1 + 548; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l6 = unpack('V', $__astroPHP_M, $t194)[1];
C1743::f1743(($l5 + 16) & 0xFFFFFFFF, $l2);
$t195 = $l5 + 20; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$l7 = unpack('V', $__astroPHP_M, $t195)[1];
$t196 = $l5 + 16; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l8 = unpack('V', $__astroPHP_M, $t196)[1];
$t197 = $l1 + 548; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
C1743::f1743(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t197)[1]);
$t198 = $l1 + 544; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$l3 = unpack('V', $__astroPHP_M, $t198)[1];
$t199 = $l5 + 12; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l9 = unpack('V', $__astroPHP_M, $t199)[1];
$t200 = $l5 + 8; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l10 = unpack('V', $__astroPHP_M, $t200)[1];
$t201 = $l5 + 56; if ($t201 < 0 || $t201 + 8 > $__astroPHP_N) __oob($t201);
$t202 = $l5 + 168; $t203 = unpack('P', $__astroPHP_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
$t204 = $l5 + 48; if ($t204 < 0 || $t204 + 8 > $__astroPHP_N) __oob($t204);
$t205 = $l5 + 160; $t206 = unpack('P', $__astroPHP_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroPHP_N) __oob($t205);
__st64($__astroPHP_M, $t205, $t206);
do {
do {
$t207 = $l3 + 8; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l4 = unpack('V', $__astroPHP_M, $t207)[1];
$t208 = $l4 + 16; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l11 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = ($l11 >= 52);
if ($t209) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t210 = $l4; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = ($l11 < (unpack('V', $__astroPHP_M, $t210)[1]));
if ($t211) { break 1; }
$t212 = $l4 + 16; $t213 = $l11; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255); $__astroPHP_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroPHP_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroPHP_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$l1 = $l11;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t214 = $l4;
if ($t214) { break 1; }
$t215 = C1786::f1786($l3, 4, 52);
$l1 = $t215;
} while (false);
$l1 = $l1;
$t216 = ($l1 === 0);
if ($t216) { break 4; }
$t217 = $l1 + 4; $t218 = $l6; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l1; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l1 + 12; $t222 = $l7; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l1 + 8; $t224 = $l8; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l1 + 16; $t226 = 4294967295; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l1 + 44; $t228 = -1; if ($t227 < 0 || $t227 + 8 > $__astroPHP_N) __oob($t227);
__st64($__astroPHP_M, $t227, $t228);
$t229 = $l1 + 40; $t230 = $l9; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l1 + 36; $t232 = $l10; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l5 + 160; if ($t233 < 0 || $t233 + 8 > $__astroPHP_N) __oob($t233);
$t234 = $l1 + 20; $t235 = unpack('P', $__astroPHP_M, $t233)[1]; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
__st64($__astroPHP_M, $t234, $t235);
$t236 = $l5 + 168; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
$t237 = $l1 + 28; $t238 = unpack('P', $__astroPHP_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
$l3 = 33;
$l1 = $l1;
break 3;
} while (false);
C1867::f1867(1078912, 40, 1082416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 33;
$l1 = $l6;
} while (false);
$t239 = $l0 + 4; $t240 = $l1; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l0; $t242 = $l3; if ($t241 < 0 || $t241 + 1 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255);
$__astroPHP_G0 = ($l5 + 240) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
