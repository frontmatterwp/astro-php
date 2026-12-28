<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10326 {
public static function f10326($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l4) > __s32(12))) ? (($l4 + 4294967283) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 40);
do {
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 36; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 28; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 7;
} while (false);
C9156::f9156(($l3 + 16) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2);
do {
$t18 = $l3 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 === 4294967294);
if ($t19) { break 1; }
$t20 = $l3 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 28; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 36; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 20; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 28; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 20; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 7;
} while (false);
C7476::f7476(($l3 + 16) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t34 = $l3 + 16; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l4 === 4294967294);
if ($t35) { break 1; }
$t36 = $l3 + 44; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 28; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 36; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 20; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l3 + 28; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 12; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 20; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 7;
} while (false);
C9158::f9158(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t50 = $l3 + 16; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l1 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l1 === 4294967294);
if ($t51) { break 5; }
$t52 = $l3 + 44; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 28; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 36; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 20; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l3 + 28; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 12; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l3 + 20; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 4; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l0; $t65 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 6;
} while (false);
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 40);
do {
$t66 = $l3 + 16; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l4 === 4294967294);
if ($t67) { break 1; }
$t68 = $l3 + 44; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 36; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 28; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 20; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 6;
} while (false);
C9156::f9156(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t82 = $l3 + 16; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l1 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l1 === 4294967294);
if ($t83) { break 4; }
$t84 = $l3 + 44; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 28; $t86 = unpack('V', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 36; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 20; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 28; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 12; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 20; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 4; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l0; $t97 = $l1; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
break 5;
} while (false);
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = ($l1 + 60) & 0xFFFFFFFF;
$l1 = ($l1 + 48) & 0xFFFFFFFF;
$t98 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 134, 128);
$t99 = $t98;
if ($t99) { break 2; }
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 40);
do {
$t100 = $l3 + 16; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l6 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = ($l6 === 4294967294);
if ($t101) { break 1; }
$t102 = $l3 + 44; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 28; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 36; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 20; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 28; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 12; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l3 + 20; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 4; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l0; $t115 = $l6; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
break 5;
} while (false);
C9156::f9156(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t116 = $l3 + 16; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l1 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l1 === 4294967294);
if ($t117) { break 1; }
$t118 = $l3 + 44; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 28; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l3 + 36; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 20; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 28; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 12; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l3 + 20; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 4; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l0; $t131 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
break 5;
} while (false);
C10330::f10330(($l3 + 16) & 0xFFFFFFFF, $l4, $l2);
do {
$t132 = $l3 + 16; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l1 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = ($l1 === 4294967294);
if ($t133) { break 1; }
$t134 = $l3 + 44; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 28; $t136 = unpack('V', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l3 + 36; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 20; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l3 + 28; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 12; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l3 + 20; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 4; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l0; $t147 = $l1; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
break 5;
} while (false);
C9158::f9158(($l3 + 16) & 0xFFFFFFFF, $l5, $l2);
$t148 = $l3 + 16; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l1 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = ($l1 === 4294967294);
if ($t149) { break 3; }
$t150 = $l3 + 44; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 28; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 36; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 20; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 28; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 12; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l3 + 20; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 4; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l0; $t163 = $l1; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
break 4;
} while (false);
$l6 = ($l1 + 101) & 0xFFFFFFFF;
$l7 = ($l1 + 44) & 0xFFFFFFFF;
$l5 = ($l1 + 100) & 0xFFFFFFFF;
$l4 = ($l1 + 88) & 0xFFFFFFFF;
do {
$t164 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 133, 64);
$t165 = $t164;
if ($t165) { break 1; }
C7486::f7486(($l3 + 16) & 0xFFFFFFFF, $l2, 40);
do {
$t166 = $l3 + 16; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l8 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = ($l8 === 4294967294);
if ($t167) { break 1; }
$t168 = $l3 + 44; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$t169 = $l0 + 28; $t170 = unpack('V', $__astroCompiler_M, $t168)[1]; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l3 + 36; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 20; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l3 + 28; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 12; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l3 + 20; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 4; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l0; $t181 = $l8; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
break 5;
} while (false);
C9158::f9158(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t182 = $l3 + 16; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$l1 = unpack('V', $__astroCompiler_M, $t182)[1];
$t183 = ($l1 === 4294967294);
if ($t183) { break 1; }
$t184 = $l3 + 44; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 28; $t186 = unpack('V', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l3 + 36; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 20; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
$t190 = $l3 + 28; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 12; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = $l3 + 20; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
$t194 = $l0 + 4; $t195 = unpack('P', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
__st64($__astroCompiler_M, $t194, $t195);
$t196 = $l0; $t197 = $l1; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
break 5;
} while (false);
C10330::f10330(($l3 + 16) & 0xFFFFFFFF, $l5, $l2);
do {
$t198 = $l3 + 16; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l1 = unpack('V', $__astroCompiler_M, $t198)[1];
$t199 = ($l1 === 4294967294);
if ($t199) { break 1; }
$t200 = $l3 + 44; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$t201 = $l0 + 28; $t202 = unpack('V', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l3 + 36; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 20; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l3 + 28; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
$t207 = $l0 + 12; $t208 = unpack('P', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
__st64($__astroCompiler_M, $t207, $t208);
$t209 = $l3 + 20; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 4; $t211 = unpack('P', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
__st64($__astroCompiler_M, $t210, $t211);
$t212 = $l0; $t213 = $l1; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$__astroCompiler_M[$t212] = chr($t213 & 255); $__astroCompiler_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroCompiler_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroCompiler_M[$t212 + 3] = chr(($t213 >> 24) & 255);
break 5;
} while (false);
C9156::f9156(($l3 + 16) & 0xFFFFFFFF, $l4, $l2);
do {
$t214 = $l3 + 16; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$l1 = unpack('V', $__astroCompiler_M, $t214)[1];
$t215 = ($l1 === 4294967294);
if ($t215) { break 1; }
$t216 = $l3 + 44; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 28; $t218 = unpack('V', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l3 + 36; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 20; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l3 + 28; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
$t223 = $l0 + 12; $t224 = unpack('P', $__astroCompiler_M, $t222)[1]; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
__st64($__astroCompiler_M, $t223, $t224);
$t225 = $l3 + 20; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
$t226 = $l0 + 4; $t227 = unpack('P', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
__st64($__astroCompiler_M, $t226, $t227);
$t228 = $l0; $t229 = $l1; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
break 5;
} while (false);
C10330::f10330(($l3 + 16) & 0xFFFFFFFF, $l6, $l2);
do {
$t230 = $l3 + 16; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l1 = unpack('V', $__astroCompiler_M, $t230)[1];
$t231 = ($l1 === 4294967294);
if ($t231) { break 1; }
$t232 = $l3 + 44; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 28; $t234 = unpack('V', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255); $__astroCompiler_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroCompiler_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroCompiler_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$t235 = $l3 + 36; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
$t236 = $l0 + 20; $t237 = unpack('P', $__astroCompiler_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
__st64($__astroCompiler_M, $t236, $t237);
$t238 = $l3 + 28; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
$t239 = $l0 + 12; $t240 = unpack('P', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
__st64($__astroCompiler_M, $t239, $t240);
$t241 = $l3 + 20; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
$t242 = $l0 + 4; $t243 = unpack('P', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
__st64($__astroCompiler_M, $t242, $t243);
$t244 = $l0; $t245 = $l1; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
break 5;
} while (false);
C9158::f9158(($l3 + 16) & 0xFFFFFFFF, $l7, $l2);
$t246 = $l3 + 16; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$l1 = unpack('V', $__astroCompiler_M, $t246)[1];
$t247 = ($l1 === 4294967294);
if ($t247) { break 3; }
$t248 = $l3 + 44; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$t249 = $l0 + 28; $t250 = unpack('V', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$__astroCompiler_M[$t249] = chr($t250 & 255); $__astroCompiler_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroCompiler_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroCompiler_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$t251 = $l3 + 36; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l0 + 20; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l3 + 28; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
$t255 = $l0 + 12; $t256 = unpack('P', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
__st64($__astroCompiler_M, $t255, $t256);
$t257 = $l3 + 20; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
$t258 = $l0 + 4; $t259 = unpack('P', $__astroCompiler_M, $t257)[1]; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
__st64($__astroCompiler_M, $t258, $t259);
$t260 = $l0; $t261 = $l1; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$__astroCompiler_M[$t260] = chr($t261 & 255); $__astroCompiler_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroCompiler_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroCompiler_M[$t260 + 3] = chr(($t261 >> 24) & 255);
break 4;
} while (false);
$t262 = C730::f730($l5);
$t263 = $l3 + 15; $t264 = $t262 & 255; if ($t263 < 0 || $t263 + 1 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255);
C9155::f9155(($l3 + 16) & 0xFFFFFFFF, ($l3 + 15) & 0xFFFFFFFF, $l4, $l1, $l2, 1);
do {
$t265 = $l3 + 16; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$l1 = unpack('V', $__astroCompiler_M, $t265)[1];
$t266 = ($l1 === 4294967294);
if ($t266) { break 1; }
$t267 = $l3 + 44; if ($t267 < 0 || $t267 + 4 > $__astroCompiler_N) __oob($t267);
$t268 = $l0 + 28; $t269 = unpack('V', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$__astroCompiler_M[$t268] = chr($t269 & 255); $__astroCompiler_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroCompiler_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroCompiler_M[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = $l3 + 36; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l0 + 20; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
$t273 = $l3 + 28; if ($t273 < 0 || $t273 + 8 > $__astroCompiler_N) __oob($t273);
$t274 = $l0 + 12; $t275 = unpack('P', $__astroCompiler_M, $t273)[1]; if ($t274 < 0 || $t274 + 8 > $__astroCompiler_N) __oob($t274);
__st64($__astroCompiler_M, $t274, $t275);
$t276 = $l3 + 20; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
$t277 = $l0 + 4; $t278 = unpack('P', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
__st64($__astroCompiler_M, $t277, $t278);
$t279 = $l0; $t280 = $l1; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$__astroCompiler_M[$t279] = chr($t280 & 255); $__astroCompiler_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroCompiler_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroCompiler_M[$t279 + 3] = chr(($t280 >> 24) & 255);
break 4;
} while (false);
C8874::f8874(($l3 + 16) & 0xFFFFFFFF, $l2, 1207502, 5);
do {
$t281 = $l3 + 16; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$l1 = unpack('V', $__astroCompiler_M, $t281)[1];
$t282 = ($l1 === 4294967294);
if ($t282) { break 1; }
$t283 = $l3 + 44; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$t284 = $l0 + 28; $t285 = unpack('V', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$__astroCompiler_M[$t284] = chr($t285 & 255); $__astroCompiler_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroCompiler_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroCompiler_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$t286 = $l3 + 36; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
$t287 = $l0 + 20; $t288 = unpack('P', $__astroCompiler_M, $t286)[1]; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
__st64($__astroCompiler_M, $t287, $t288);
$t289 = $l3 + 28; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
$t290 = $l0 + 12; $t291 = unpack('P', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 8 > $__astroCompiler_N) __oob($t290);
__st64($__astroCompiler_M, $t290, $t291);
$t292 = $l3 + 20; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
$t293 = $l0 + 4; $t294 = unpack('P', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
__st64($__astroCompiler_M, $t293, $t294);
$t295 = $l0; $t296 = $l1; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$__astroCompiler_M[$t295] = chr($t296 & 255); $__astroCompiler_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroCompiler_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroCompiler_M[$t295 + 3] = chr(($t296 >> 24) & 255);
break 4;
} while (false);
C9155::f9155($l0, $l6, $l4, $l7, $l2, 1);
break 3;
} while (false);
C9155::f9155($l0, $l4, $l1, $l5, $l2, 0);
break 2;
} while (false);
C7486::f7486($l0, $l2, 41);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
