<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11722 {
public static function f11722($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$l12 = 0;
do {
$t0 = $l0;
if ($t0) { break 1; }
$t1 = C11717::f11717($l1);
$s0 = $t1;
return $s0;
} while (false);
do {
$t2 = ($l1 < 4294967232);
if ($t2) { break 1; }
$t3 = 0 + 1280612; $t4 = 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
$l2 = (($l1 < 11)) ? 16 : ((($l1 + 19) & 0xFFFFFFFF) & 4294967280);
$l3 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = $l4 & 4294967288;
do {
do {
do {
$t6 = $l4 & 3;
if ($t6) { break 1; }
$t7 = ($l2 < 256);
if ($t7) { break 2; }
$t8 = ($l5 <= $l2);
if ($t8) { break 2; }
$t9 = 0 + 1282316; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((($l5 - $l2) & 0xFFFFFFFF) <= (((unpack('V', $__astroCompiler_M, $t9)[1]) << (1 & 31)) & 0xFFFFFFFF));
if ($t10) { break 3; }
break 2;
} while (false);
$l6 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l7 = ($l6 + $l5) & 0xFFFFFFFF;
do {
$t11 = ($l5 < $l2);
if ($t11) { break 1; }
$l1 = ($l5 - $l2) & 0xFFFFFFFF;
$t12 = ($l1 < 16);
if ($t12) { break 3; }
$t13 = $l3; $t14 = ($l2 | ($l4 & 1)) | 2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
$t15 = $l2 + 4; $t16 = $l1 | 3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l7 + 4; $t19 = (unpack('V', $__astroCompiler_M, $t17)[1]) | 1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C11723::f11723($l2, $l1);
$s0 = $l0;
return $s0;
} while (false);
do {
$t20 = 0 + 1281860; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($l7 !== (unpack('V', $__astroCompiler_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = 0 + 1281848; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = ((unpack('V', $__astroCompiler_M, $t22)[1]) + $l5) & 0xFFFFFFFF;
$t23 = ($l5 <= $l2);
if ($t23) { break 2; }
$t24 = $l3; $t25 = ($l2 | ($l4 & 1)) | 2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l1 = ($l6 + $l2) & 0xFFFFFFFF;
$t26 = 0 + 1281860; $t27 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l2 = ($l5 - $l2) & 0xFFFFFFFF;
$t28 = 0 + 1281848; $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; $t31 = $l2 | 1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
do {
$t32 = 0 + 1281856; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ($l7 !== (unpack('V', $__astroCompiler_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = 0 + 1281844; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = ((unpack('V', $__astroCompiler_M, $t34)[1]) + $l5) & 0xFFFFFFFF;
$t35 = ($l5 < $l2);
if ($t35) { break 2; }
do {
do {
$l1 = ($l5 - $l2) & 0xFFFFFFFF;
$t36 = ($l1 < 16);
if ($t36) { break 1; }
$t37 = $l3; $t38 = ($l2 | ($l4 & 1)) | 2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
$t39 = $l2 + 4; $t40 = $l1 | 1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l5 = ($l6 + $l5) & 0xFFFFFFFF;
$t41 = $l5; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l5 + 4; $t45 = (unpack('V', $__astroCompiler_M, $t43)[1]) & 4294967294; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = $l3; $t47 = (($l4 & 1) | $l5) | 2; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = ($l6 + $l5) & 0xFFFFFFFF;
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 4; $t50 = (unpack('V', $__astroCompiler_M, $t48)[1]) | 1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l2 = 0;
$l1 = 0;
} while (false);
$t51 = 0 + 1281856; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = 0 + 1281844; $t54 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
$t55 = $l7 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l8 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l8 & 2;
if ($t56) { break 1; }
$l9 = (($l8 & 4294967288) + $l5) & 0xFFFFFFFF;
$t57 = ($l9 < $l2);
if ($t57) { break 1; }
$l10 = ($l9 - $l2) & 0xFFFFFFFF;
$t58 = $l7 + 12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
do {
do {
$t59 = ($l8 > 255);
if ($t59) { break 1; }
do {
$t60 = $l7 + 8; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l5 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l1 !== $l5);
if ($t61) { break 1; }
$t62 = 0 + 1281836; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = 0 + 1281836; $t64 = (unpack('V', $__astroCompiler_M, $t62)[1]) & (__rotl32(4294967294, ($l8 >> (3 & 31)))); if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 3;
} while (false);
$t65 = $l1 + 8; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l5 + 12; $t68 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
break 2;
} while (false);
$t69 = $l7 + 24; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l11 = unpack('V', $__astroCompiler_M, $t69)[1];
do {
do {
$t70 = ($l1 === $l7);
if ($t70) { break 1; }
$t71 = $l7 + 8; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l5 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l5 + 12; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 8; $t75 = $l5; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$t76 = $l7 + 20; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = ($l5 === 0);
if ($t77) { break 1; }
$l8 = ($l7 + 20) & 0xFFFFFFFF;
break 2;
} while (false);
$t78 = $l7 + 16; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l5 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = ($l5 === 0);
if ($t79) { break 2; }
$l8 = ($l7 + 16) & 0xFFFFFFFF;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = $l8;
$l1 = $l5;
$l8 = ($l1 + 20) & 0xFFFFFFFF;
$t80 = $l1 + 20; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l5 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l5;
if ($t81) { continue 1; }
$l8 = ($l1 + 16) & 0xFFFFFFFF;
$t82 = $l1 + 16; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l5;
if ($t83) { continue 1; }
break;
}
$t84 = $l12; $t85 = 0; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
$l1 = 0;
} while (false);
$t86 = ($l11 === 0);
if ($t86) { break 1; }
do {
do {
$t87 = $l7 + 28; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l8 = unpack('V', $__astroCompiler_M, $t87)[1];
$l5 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t88 = $l5 + 1282140; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ($l7 !== (unpack('V', $__astroCompiler_M, $t88)[1]));
if ($t89) { break 1; }
$t90 = (($l5 + 1282140) & 0xFFFFFFFF); $t91 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1;
if ($t92) { break 2; }
$t93 = 0 + 1281840; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = 0 + 1281840; $t95 = (unpack('V', $__astroCompiler_M, $t93)[1]) & (__rotl32(4294967294, $l8)); if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t96 = $l11 + 16; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$t97 = ((unpack('V', $__astroCompiler_M, $t96)[1]) !== $l7);
if ($t97) { break 1; }
$t98 = $l11 + 16; $t99 = $l1; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
break 2;
} while (false);
$t100 = $l11 + 20; $t101 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
} while (false);
$t102 = ($l1 === 0);
if ($t102) { break 2; }
} while (false);
$t103 = $l1 + 24; $t104 = $l11; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
do {
$t105 = $l7 + 16; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l5 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = ($l5 === 0);
if ($t106) { break 1; }
$t107 = $l1 + 16; $t108 = $l5; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l5 + 24; $t110 = $l1; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
} while (false);
$t111 = $l7 + 20; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l5 = unpack('V', $__astroCompiler_M, $t111)[1];
$t112 = ($l5 === 0);
if ($t112) { break 1; }
$t113 = $l1 + 20; $t114 = $l5; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l5 + 24; $t116 = $l1; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
} while (false);
do {
$t117 = ($l10 > 15);
if ($t117) { break 1; }
$t118 = $l3; $t119 = (($l4 & 1) | $l9) | 2; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l1 = ($l6 + $l9) & 0xFFFFFFFF;
$t120 = $l1 + 4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l1 + 4; $t122 = (unpack('V', $__astroCompiler_M, $t120)[1]) | 1; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
$t123 = $l3; $t124 = ($l2 | ($l4 & 1)) | 2; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$l1 = ($l6 + $l2) & 0xFFFFFFFF;
$t125 = $l1 + 4; $t126 = $l10 | 3; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$l2 = ($l6 + $l9) & 0xFFFFFFFF;
$t127 = $l2 + 4; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l2 + 4; $t129 = (unpack('V', $__astroCompiler_M, $t127)[1]) | 1; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
C11723::f11723($l1, $l10);
$s0 = $l0;
return $s0;
} while (false);
do {
$t130 = C11717::f11717($l1);
$l2 = $t130;
$t131 = $l2;
if ($t131) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t132 = $l3; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l5 = unpack('V', $__astroCompiler_M, $t132)[1];
$l5 = ((($l5 & 3) ? 4294967292 : 4294967288) + ($l5 & 4294967288)) & 0xFFFFFFFF;
$l1 = (($l5 < $l1)) ? $l5 : $l1;
$t133 = ($l1 === 0);
if ($t133) { break 1; }
__copy($__astroCompiler_M, $l2, $l0, $l1);
} while (false);
C11720::f11720($l0);
$l0 = $l2;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
