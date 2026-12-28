<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6952 {
public static function f6952($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 2;
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
do {
do {
$t2 = C6920::f6920($l1, 112);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t4 = C6920::f6920($l1, 80);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
$l5 = 1;
} while (false);
do {
do {
do {
$t6 = C6920::f6920($l1, 123);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l3 + 32) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t10 = $l3 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (((unpack('V', $__astroCompiler_M, $t10)[1]) & 1) === 0);
if ($t11) { break 1; }
do {
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t13) { break 1; }
$t14 = ($l4 === 95);
if ($t14) { break 5; }
$t15 = (((($l4 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t15) { break 5; }
} while (false);
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ($l7 !== (unpack('V', $__astroCompiler_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = ($l6 === $l4);
if ($t19) { break 2; }
} while (false);
C6939::f6939(($l3 + 24) & 0xFFFFFFFF, $l1, $l6, $l4);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l8 === 0);
if ($t21) { break 1; }
$t22 = $l3 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C6920::f6920($l1, 61);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = $l1 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
C6985::f6985(($l3 + 16) & 0xFFFFFFFF, $l1);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l10 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l10 === 0);
if ($t27) { break 1; }
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l11 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = C6986::f6986($l8, $l9, $l10, $l11);
$t30 = ($t29 === 0);
if ($t30) { break 2; }
$l4 = 0;
break 7;
} while (false);
$t31 = $l1 + 24; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 20; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C6985::f6985(($l3 + 8) & 0xFFFFFFFF, $l1);
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l7 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l7 === 0);
if ($t36) { break 7; }
$l8 = 1161737;
$l9 = 16;
do {
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = C6986::f6986(1161737, 16, $l7, $l11);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l4 = 0;
$l10 = $l7;
break 7;
} while (false);
$l10 = 0;
do {
$t40 = C6869::f6869(1172688, $l7, $l11);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l4 = 0;
break 6;
} while (false);
do {
$t42 = C6869::f6869(1172952, $l7, $l11);
$t43 = $t42;
if ($t43) { break 1; }
$t44 = $l1 + 56; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C6987::f6987(($l4 + $l6) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroCompiler_M, $t45)[1])) & 0xFFFFFFFF, 1161753, 17);
$l1 = $t46;
break 3;
} while (false);
do {
$t47 = $l1 + 49; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = ((ord($__astroCompiler_M[$t47])) === 0);
if ($t48) { break 1; }
$l4 = 1;
break 6;
} while (false);
$t49 = $l1 + 56; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 24; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l1 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 48; $t52 = $l11; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3 + 44; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 76; $t56 = 10; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 68; $t58 = 10; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 64; $t60 = 1161884; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 72; $t62 = ($l3 + 44) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C6940::f6940(($l3 + 52) & 0xFFFFFFFF, 1075377, ($l3 + 64) & 0xFFFFFFFF);
$t63 = C6881::f6881(($l3 + 52) & 0xFFFFFFFF);
$t64 = C6882::f6882($t63, 1163414, 45);
$t65 = C6877::f6877($t64, ($l4 + $l6) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$l1 = $t65;
break 2;
} while (false);
$t66 = $l1 + 56; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l2 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l1 + 24; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = C6987::f6987(($l2 + $l4) & 0xFFFFFFFF, ($l2 + (unpack('V', $__astroCompiler_M, $t67)[1])) & 0xFFFFFFFF, 1161733, 4);
$l1 = $t68;
} while (false);
$t69 = $l0; $t70 = $l1; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
break 7;
} while (false);
C6938::f6938($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l11;
$l8 = $l7;
} while (false);
$t71 = C6920::f6920($l1, 125);
$t72 = $t71;
if ($t72) { break 2; }
} while (false);
$t73 = $l1 + 56; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l4 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = C6949::f6949(($l4 + $l2) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroCompiler_M, $t74)[1])) & 0xFFFFFFFF, 1161710, 23);
$t76 = $l0; $t77 = $t75; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 2;
} while (false);
$t78 = $l1 + 56; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l7 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l1 + 24; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l1 = ($l7 + (unpack('V', $__astroCompiler_M, $t79)[1])) & 0xFFFFFFFF;
$l2 = ($l7 + $l2) & 0xFFFFFFFF;
do {
$t80 = $l4 & $l5;
if ($t80) { break 1; }
$t81 = $l0 + 24; $t82 = $l5; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 20; $t84 = $l11; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 16; $t86 = $l10; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 12; $t88 = $l9; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 8; $t90 = $l8; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 4; $t92 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0; $t94 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
break 3;
} while (false);
$t95 = $l3 + 48; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 44; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 76; $t100 = 10; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l3 + 68; $t102 = 10; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 64; $t104 = 1161884; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 72; $t106 = ($l3 + 44) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
C6940::f6940(($l3 + 52) & 0xFFFFFFFF, 1074405, ($l3 + 64) & 0xFFFFFFFF);
$t107 = C6881::f6881(($l3 + 52) & 0xFFFFFFFF);
$t108 = C6877::f6877($t107, $l2, $l1);
$t109 = C6882::f6882($t108, 1163738, 96);
$t110 = $l0; $t111 = $t109; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
} while (false);
$l4 = 255;
} while (false);
$t112 = $l0 + 25; $t113 = $l4; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
