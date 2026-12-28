<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11224 {
public static function f11224($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967295));
$l5 = $l2;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t1 = $l4;
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 5; } else { break 3; }
} while (false);
do {
do {
do {
do {
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967295);
if ($t6) { break 1; }
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 4; } else { break 2; }
} while (false);
C10869::f10869($l3, $l1, $l5);
do {
$t10 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l5 === 4294967295);
if ($t11) { break 1; }
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('g', $__astroCompiler_M, $t12)[1];
$t13 = $l0; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
__stb($__astroCompiler_M, $t15, pack('g', $t16));
break 10;
} while (false);
$t17 = $l0; $t18 = 4294967294; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 9;
} while (false);
$t19 = $l0; $t20 = 4294967294; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 8;
} while (false);
$t21 = $l5 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
continue 2;
} while (false);
break;
}
$l2 = ($l5 + 4) & 0xFFFFFFFF;
$t22 = C11254::f11254($l2);
$l4 = $t22;
$t23 = $l3 + 28; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 48; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 56; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = C7522::f7522(12);
$l4 = $t31;
$t32 = $l3 + 48; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l4; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 56; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l4 + 8; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 24; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 20; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C11224::f11224(($l3 + 8) & 0xFFFFFFFF, $l1, ($l3 + 20) & 0xFFFFFFFF);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
do {
$t42 = $l3 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 4294967294);
if ($t43) { break 1; }
$t44 = $l3 + 8; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 32; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = C11254::f11254($l5);
$l5 = $t47;
$t48 = $l3 + 60; $t49 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l3 + 48; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l5 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 56; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C10562::f10562(($l3 + 40) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
C10764::f10764($l0, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
break 6;
} while (false);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
$t56 = C11254::f11254($l5);
$l5 = $t56;
$t57 = $l3 + 28; $t58 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 48; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l5 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 56; $t64 = unpack('V', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = C7522::f7522(12);
$l5 = $t65;
$t66 = $l3 + 48; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l5; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l3 + 56; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l5 + 8; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 24; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 20; $t75 = 4294967295; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C11224::f11224(($l3 + 8) & 0xFFFFFFFF, $l1, ($l3 + 20) & 0xFFFFFFFF);
do {
$t76 = $l3 + 8; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ((unpack('V', $__astroCompiler_M, $t76)[1]) === 4294967294);
if ($t77) { break 1; }
$t78 = $l3 + 8; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l3 + 32; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = C11254::f11254($l2);
$l5 = $t81;
$t82 = $l3 + 60; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l5; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l3 + 48; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l5 + 8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 56; $t89 = unpack('V', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
C10562::f10562(($l3 + 40) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
C10764::f10764($l0, ($l3 + 40) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
break 6;
} while (false);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
$t90 = $l0; $t91 = 4294967294; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 5;
} while (false);
$t92 = $l0; $t93 = 4294967294; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 4;
} while (false);
$t94 = $l5 + 4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l1 = unpack('V', $__astroCompiler_M, $t94)[1];
continue 2;
} while (false);
break;
}
$l1 = ($l5 + 4) & 0xFFFFFFFF;
$t95 = C11254::f11254($l1);
$l4 = $t95;
$t96 = $l3 + 28; $t97 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l3 + 48; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l4 + 8; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 56; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = C7522::f7522(12);
$l4 = $t104;
$t105 = $l3 + 48; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l4; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 56; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l4 + 8; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 24; $t112 = $l4; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 20; $t114 = 4294967295; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C11224::f11224(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, $l2);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
do {
$t115 = $l3 + 8; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = ((unpack('V', $__astroCompiler_M, $t115)[1]) === 4294967294);
if ($t116) { break 1; }
$t117 = $l3 + 8; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l3 + 32; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = C11254::f11254($l5);
$l5 = $t120;
$t121 = $l3 + 60; $t122 = $l5; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l3 + 48; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l5 + 8; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l3 + 56; $t128 = unpack('V', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
C10562::f10562(($l3 + 40) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
C10764::f10764($l0, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
$t129 = C11254::f11254($l5);
$l5 = $t129;
$t130 = $l3 + 28; $t131 = $l5; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l5; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
$t133 = $l3 + 48; $t134 = unpack('P', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__st64($__astroCompiler_M, $t133, $t134);
$t135 = $l5 + 8; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l3 + 56; $t137 = unpack('V', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = C7522::f7522(12);
$l5 = $t138;
$t139 = $l3 + 48; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
$t140 = $l5; $t141 = unpack('P', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
__st64($__astroCompiler_M, $t140, $t141);
$t142 = $l3 + 56; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l5 + 8; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 24; $t146 = $l5; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l3 + 20; $t148 = 4294967295; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
C11224::f11224(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, $l2);
do {
$t149 = $l3 + 8; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = ((unpack('V', $__astroCompiler_M, $t149)[1]) === 4294967294);
if ($t150) { break 1; }
$t151 = $l3 + 8; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l3 + 32; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = C11254::f11254($l1);
$l5 = $t154;
$t155 = $l3 + 60; $t156 = $l5; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l5; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l3 + 48; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
$t160 = $l5 + 8; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l3 + 56; $t162 = unpack('V', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
C10562::f10562(($l3 + 40) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
C10764::f10764($l0, ($l3 + 40) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
C8885::f8885(($l3 + 60) & 0xFFFFFFFF);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
C9478::f9478(($l3 + 20) & 0xFFFFFFFF);
C8885::f8885(($l3 + 28) & 0xFFFFFFFF);
$t163 = $l0; $t164 = 4294967294; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
