<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9930 {
public static function f9930($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9833::f9833(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 96; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
do {
$t16 = $l2 + 96; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 4294967295);
if ($t17) { break 1; }
$t18 = $l2 + 100; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 104; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C9217::f9217(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0; $t24 = 4294967294; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
C7550::f7550(($l2 + 96) & 0xFFFFFFFF);
C10468::f10468(($l2 + 128) & 0xFFFFFFFF, $l1);
$t25 = $l2 + 132; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
$t26 = $l2 + 128; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l3 === 4294967295);
if ($t27) { break 1; }
$t28 = $l2 + 144; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 20; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l2 + 136; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 12; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l2 + 152; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 28; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0 + 8; $t38 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 4; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = 4294967295; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
C9199::f9199(($l2 + 24) & 0xFFFFFFFF, $l4);
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l2 + 36; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l2 + 32; $t48 = $l9; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 40; $t50 = 4294967295; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t51 = $l1 + 5; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l3 = ord($__astroCompiler_M[$t51]);
$t52 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l4 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l5 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 24; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l4 + 20; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l7 = unpack('V', $__astroCompiler_M, $t55)[1];
C7549::f7549(($l2 + 128) & 0xFFFFFFFF, $l1);
do {
$t56 = $l2 + 128; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = ((unpack('V', $__astroCompiler_M, $t56)[1]) === 4294967295);
if ($t57) { break 1; }
$t58 = $l1 + 5; $t59 = $l3; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l4 + 28; $t62 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 24; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 20; $t66 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$t67 = $l2 + 152; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l2 + 80; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l2 + 144; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l2 + 72; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l2 + 136; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 64; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 128; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$l10 = unpack('P', $__astroCompiler_M, $t76)[1];
$t77 = $l2 + 56; $t78 = $l10; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
do {
$t79 = ((($l10 & 0xFFFFFFFF)) !== 4294967295);
if ($t79) { break 1; }
$t80 = $l2 + 64; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l2 + 92; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 60; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l3 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l2 + 88; $t85 = $l3; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
do {
do {
$t86 = $l2 + 40; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ((unpack('V', $__astroCompiler_M, $t86)[1]) !== 4294967295);
if ($t87) { break 1; }
C10508::f10508(($l2 + 128) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
C9288::f9288(($l2 + 40) & 0xFFFFFFFF);
$t88 = $l2 + 136; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l2 + 48; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 128; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$l10 = unpack('P', $__astroCompiler_M, $t91)[1];
$t92 = $l2 + 40; $t93 = $l10; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t94) { break 2; }
} while (false);
C10095::f10095(($l2 + 40) & 0xFFFFFFFF, 32);
do {
$t95 = ($l4 !== 4294967295);
if ($t95) { break 1; }
$t96 = $l3 + 8; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l4 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = $l3 + 4; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l3 = unpack('V', $__astroCompiler_M, $t97)[1];
} while (false);
C7380::f7380(($l2 + 40) & 0xFFFFFFFF, $l3, $l4);
} while (false);
C305::f305(($l2 + 88) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C7550::f7550(($l2 + 56) & 0xFFFFFFFF);
$l1 = 4294967295;
do {
do {
$t98 = $l2 + 40; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ((unpack('V', $__astroCompiler_M, $t98)[1]) === 4294967295);
if ($t99) { break 1; }
$t100 = $l2 + 48; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l2 + 136; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 40; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l2 + 128; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
C10997::f10997(($l2 + 16) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t106 = $l2 + 16; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l9 = unpack('V', $__astroCompiler_M, $t106)[1];
C7468::f7468(($l2 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = $l8;
} while (false);
$t107 = $l0 + 8; $t108 = $l1; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0 + 4; $t110 = $l9; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l0; $t112 = 4294967294; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
