<?php
namespace AstroPHP\Internal\Generated;
final class C73 {
public static function f73($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 256) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C1792::f1792(($l3 + 8) & 0xFFFFFFFF);
C872::f872(($l3 + 168) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 134349057);
$t0 = $l3 + 176; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l3 + 180; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l3 + 184; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 172; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C928::f928(($l3 + 20) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], 65536);
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 180; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 176; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 168; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 172; $t13 = ($l5 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C74::f74(($l3 + 76) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
$t14 = $l3 + 36; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3 + 40; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 184; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 180; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 176; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3 + 168; $t23 = 17179869184; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
do {
$t24 = $l3 + 52; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 1; }
C29::f29(($l3 + 168) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
C1615::f1615($l3, ($l3 + 56) & 0xFFFFFFFF);
do {
$t26 = $l3 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l5 === 0);
if ($t27) { break 1; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C27::f27(($l3 + 168) & 0xFFFFFFFF, $l4);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l8;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l8;
if ($t29) { continue 1; }
break;
}
} while (false);
$t30 = $l3 + 176; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 232; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 168; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l10 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l3 + 224; $t35 = $l10; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l3 + 112; $t37 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 108; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 100; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 104; $t43 = ($l6 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l4 = ($l3 + 232) & 0xFFFFFFFF;
do {
$t44 = ($l7 <= (((($l10 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF));
if ($t44) { break 1; }
C91::f91(($l3 + 224) & 0xFFFFFFFF, $l5, $l7, 4, 20);
} while (false);
$t45 = $l3 + 228; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l10 = unpack('P', $__astroPHP_M, $t45)[1];
$t46 = $l3 + 240; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 244; $t49 = __rotl64($l10, 32); if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
C4::f4(($l3 + 100) & 0xFFFFFFFF, ($l3 + 240) & 0xFFFFFFFF);
$t50 = $l3 + 232; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l3 + 228; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l3 + 100; $t53 = ($l3 + 255) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
do {
$t54 = ($l5 < 2);
if ($t54) { break 1; }
do {
$t55 = ($l5 < 21);
if ($t55) { break 1; }
C52::f52($l4, $l5, ($l3 + 100) & 0xFFFFFFFF);
break 2;
} while (false);
C57::f57($l4, $l5, 1, $l3);
} while (false);
do {
$t56 = $l3 + 232; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l9 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l9 < 2);
if ($t57) { break 1; }
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
$t58 = $l3 + 228; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l6 = unpack('V', $__astroPHP_M, $t58)[1];
$l5 = ($l6 + 40) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l5 = $l5;
$t59 = (($l5 + 4294967284) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = (($l5 + 4294967264) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ((unpack('V', $__astroPHP_M, $t59)[1]) !== (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = (($l5 + 4294967288) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = (($l5 + 4294967268) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) !== (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
$l8 = ($l4 + 1) & 0xFFFFFFFF;
do {
$t65 = ((($l4 + 2) & 0xFFFFFFFF) < $l9);
if ($t65) { break 1; }
$l9 = $l8;
break 4;
} while (false);
$l5 = $l5;
$l4 = ((($l9 - $l4) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
do {
do {
$l5 = $l5;
$t66 = (($l5 + 8) & 0xFFFFFFFF); if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l8 = $l8;
$l4 = ($l6 + (__mul32($l8, 20))) & 0xFFFFFFFF;
$t67 = (($l4 + 4294967284) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
$t69 = (($l5 + 12) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (($l4 + 4294967288) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t69)[1]) !== (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
$l4 = $l8;
break 2;
} while (false);
$t72 = $l5 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 16; $t74 = unpack('V', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l5 + 8; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l4 + 8; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l5; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l4; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$l4 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$l8 = $l4;
$l9 = $l8;
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l4 = $l7;
$l8 = $l8;
$t81 = ($l7 === 0);
if ($t81) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l8;
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$t82 = ($l7 !== $l8);
if ($t82) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = $l3 + 232; $t84 = $l9; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
$l7 = ($l3 + 44) & 0xFFFFFFFF;
$t85 = $l3 + 232; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = $l3 + 96; $t87 = unpack('V', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l3 + 224; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l3 + 88; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
C1105::f1105(($l3 + 240) & 0xFFFFFFFF, $l1, $l2);
C1106::f1106(($l3 + 100) & 0xFFFFFFFF, ($l3 + 240) & 0xFFFFFFFF);
do {
$t91 = $l3 + 100; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ((unpack('V', $__astroPHP_M, $t91)[1]) === 0);
if ($t92) { break 1; }
$t93 = $l3 + 116; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l3 + 184; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l3 + 108; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l3 + 176; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l3 + 100; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l3 + 168; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
C1114::f1114(($l3 + 168) & 0xFFFFFFFF, $l7);
$t102 = $l3 + 96; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l4 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = ($l4 === 0);
if ($t103) { break 1; }
$t104 = $l3 + 92; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l5 = ((unpack('V', $__astroPHP_M, $t104)[1]) + 8) & 0xFFFFFFFF;
$l4 = __mul32($l4, 20);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C1113::f1113(($l3 + 168) & 0xFFFFFFFF, $l5);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967276) & 0xFFFFFFFF;
$l4 = $l8;
$t105 = $l8;
if ($t105) { continue 1; }
break;
}
} while (false);
C112::f112(($l3 + 240) & 0xFFFFFFFF, 8, 8);
C87::f87();
do {
do {
do {
$t106 = C83::f83(32, 4);
$l5 = $t106;
$t107 = ($l5 === 0);
if ($t107) { break 1; }
$t108 = $l5; $t109 = 0; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l3 + 144; $t111 = $l5; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 140; $t113 = $l5; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 108; $t115 = 8589934592; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l3 + 100; $t117 = 4294967296; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l3 + 152; $t119 = 0; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l3 + 136; $t121 = 9; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l3 + 128; $t123 = 4294967296; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l3 + 120; $t125 = 4294967296; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l3 + 116; $t127 = 32; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
$t128 = $l3 + 148; $t129 = ($l5 + 32) & 0xFFFFFFFF; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 92; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$t131 = $l3 + 172; $t132 = unpack('P', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
$t133 = $l3 + 168; $t134 = $l7; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C65::f65(($l3 + 168) & 0xFFFFFFFF, ($l3 + 100) & 0xFFFFFFFF);
$t135 = $l3 + 148; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$t136 = $l3 + 216; $t137 = unpack('P', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
__st64($__astroPHP_M, $t136, $t137);
$t138 = $l3 + 140; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$t139 = $l3 + 208; $t140 = unpack('P', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$t141 = $l3 + 132; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
$t142 = $l3 + 200; $t143 = unpack('P', $__astroPHP_M, $t141)[1]; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
__st64($__astroPHP_M, $t142, $t143);
$t144 = $l3 + 124; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
$t145 = $l3 + 192; $t146 = unpack('P', $__astroPHP_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$t147 = $l3 + 116; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l3 + 184; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l3 + 108; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l3 + 176; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l3 + 100; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l3 + 168; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
C1564::f1564(($l3 + 156) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
$t156 = $l3 + 80; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l5 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = $l3 + 84; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = $l3 + 180; $t159 = ($l5 + (__mul32((unpack('V', $__astroPHP_M, $t157)[1]), 40))) & 0xFFFFFFFF; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l3 + 76; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = $l3 + 176; $t162 = unpack('V', $__astroPHP_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 172; $t164 = $l5; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 168; $t166 = $l5; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
C75::f75(($l3 + 224) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
C114::f114(($l3 + 168) & 0xFFFFFFFF, 128, 0, 1, 1);
$t167 = $l3 + 172; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l5 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = $l3 + 168; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$t169 = ((unpack('V', $__astroPHP_M, $t168)[1]) === 1);
if ($t169) { break 2; }
$t170 = $l3 + 248; $t171 = 0; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l3 + 176; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = $l3 + 244; $t174 = unpack('V', $__astroPHP_M, $t172)[1]; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l3 + 240; $t176 = $l5; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l3 + 168; $t178 = ($l3 + 240) & 0xFFFFFFFF; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
do {
do {
$t179 = C63::f63(($l3 + 168) & 0xFFFFFFFF, ($l3 + 224) & 0xFFFFFFFF);
$l4 = $t179;
$t180 = ($l4 === 0);
if ($t180) { break 1; }
C132::f132(($l3 + 240) & 0xFFFFFFFF);
C106::f106(($l3 + 240) & 0xFFFFFFFF);
$l4 = $l4;
$l8 = 4294967295;
break 2;
} while (false);
$t181 = $l3 + 248; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l5 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l3 + 244; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l4 = unpack('V', $__astroPHP_M, $t182)[1];
$t183 = $l3 + 240; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l8 = unpack('V', $__astroPHP_M, $t183)[1];
} while (false);
$l4 = $l4;
$l5 = $l5;
$l8 = $l8;
$t184 = ($l8 === 4294967295);
if ($t184) { break 3; }
$t185 = $l3 + 248; $t186 = $l5; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l3 + 244; $t188 = $l4; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l3 + 240; $t190 = $l8; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l3 + 180; $t192 = 1; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l3 + 172; $t194 = 1; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l3 + 176; $t196 = ($l3 + 240) & 0xFFFFFFFF; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l3 + 168; $t198 = ($l3 + 156) & 0xFFFFFFFF; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
C1858::f1858($l0, 1049733, ($l3 + 168) & 0xFFFFFFFF);
C132::f132(($l3 + 240) & 0xFFFFFFFF);
C106::f106(($l3 + 240) & 0xFFFFFFFF);
C105::f105(($l3 + 224) & 0xFFFFFFFF);
C121::f121(($l3 + 224) & 0xFFFFFFFF);
C132::f132(($l3 + 156) & 0xFFFFFFFF);
C106::f106(($l3 + 156) & 0xFFFFFFFF);
C112::f112(($l3 + 88) & 0xFFFFFFFF, 4, 20);
C960::f960(($l3 + 20) & 0xFFFFFFFF);
C950::f950(($l3 + 20) & 0xFFFFFFFF);
$l5 = ($l3 + 32) & 0xFFFFFFFF;
C132::f132($l5);
C951::f951($l5);
C1793::f1793(($l3 + 8) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l3 + 256) & 0xFFFFFFFF;
return;
} while (false);
C1855::f1855(4, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = $l3 + 176; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
C1851::f1851($l5, unpack('V', $__astroPHP_M, $t199)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t200 = $l3 + 168; $t201 = $l4; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
C1904::f1904(1060144, 43, ($l3 + 168) & 0xFFFFFFFF, 1060128, 1060112);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
