<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7485 {
public static function f7485($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 351)) ? (($l4 + 4294966944) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 1; } else { break 2; }
} while (false);
C244::f244(($l3 + 32) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t2 = $l3 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C8874::f8874($l0, $l2, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
break 8;
} while (false);
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, 1204620, 4);
do {
$t4 = $l3 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 4294967294);
if ($t5) { break 1; }
$t6 = $l3 + 92; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 28; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 84; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 76; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 68; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l0; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 8;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = C10232::f10232($l4, $l1);
C7484::f7484($l0, $l4, $l2, $t21);
break 7;
} while (false);
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t22)[1]), 20);
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$l6 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l5 === 0);
if ($t24) { break 5; }
do {
$t25 = $l6 & 1;
if ($t25) { break 1; }
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, 1207502, 5);
$t26 = $l3 + 64; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l6 === 4294967294);
if ($t27) { break 1; }
$t28 = $l3 + 92; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 28; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 84; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 20; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 76; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 12; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 68; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 4; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 8;
} while (false);
$t42 = C10232::f10232($l4, $l1);
C7484::f7484(($l3 + 64) & 0xFFFFFFFF, $l4, $l2, $t42);
do {
$t43 = $l3 + 64; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l6 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l6 === 4294967294);
if ($t44) { break 1; }
$t45 = $l3 + 92; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 28; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 84; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 20; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 76; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 68; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 4; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l0; $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 8;
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t59 = $l1 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t59)[1]), 20);
$t60 = $l1 + 8; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
$l6 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t61 = ($l5 === 0);
if ($t61) { break 5; }
do {
$t62 = $l6 & 1;
if ($t62) { break 1; }
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, 1207507, 4);
$t63 = $l3 + 64; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l6 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = ($l6 === 4294967294);
if ($t64) { break 1; }
$t65 = $l3 + 92; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 28; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 84; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 20; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 76; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 12; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 68; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 4; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l0; $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 7;
} while (false);
$t79 = C10232::f10232($l4, $l1);
C7484::f7484(($l3 + 64) & 0xFFFFFFFF, $l4, $l2, $t79);
do {
$t80 = $l3 + 64; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l6 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = ($l6 === 4294967294);
if ($t81) { break 1; }
$t82 = $l3 + 92; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 28; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 84; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 20; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l3 + 76; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 12; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l3 + 68; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 4; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l0; $t95 = $l6; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 7;
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7486::f7486(($l3 + 64) & 0xFFFFFFFF, $l2, 40);
do {
$t96 = $l3 + 64; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l4 = unpack('V', $__astroCompiler_M, $t96)[1];
$t97 = ($l4 === 4294967294);
if ($t97) { break 1; }
$t98 = $l3 + 92; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 28; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l3 + 84; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 20; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l3 + 76; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 12; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l3 + 68; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 4; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l0; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 5;
} while (false);
do {
$t112 = C8870::f8870($l1);
$l7 = $t112;
$l4 = $l7 & 255;
$t113 = ($l4 < 2);
if ($t113) { break 1; }
C7486::f7486(($l3 + 64) & 0xFFFFFFFF, $l2, 40);
$t114 = $l3 + 64; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l5 = unpack('V', $__astroCompiler_M, $t114)[1];
$t115 = ($l5 === 4294967294);
if ($t115) { break 1; }
$t116 = $l3 + 92; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 28; $t118 = unpack('V', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 84; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 20; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l3 + 76; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 12; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l3 + 68; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 4; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l0; $t129 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
break 5;
} while (false);
$l6 = ($l1 + 12) & 0xFFFFFFFF;
C8871::f8871(($l3 + 16) & 0xFFFFFFFF, $l1);
$t130 = $l3 + 20; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l1 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l3 + 16; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l5 = unpack('V', $__astroCompiler_M, $t131)[1];
$t132 = $l3 + 56; $t133 = 0; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255);
$l4 = (($l4 > 1)) ? $l4 : 1;
$t134 = $l3 + 53; $t135 = $l4; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
$t136 = $l3 + 52; $t137 = $l4; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
$t138 = $l3 + 44; $t139 = 5; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l3 + 40; $t141 = 1213552; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l4 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C8875::f8875(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
do {
do {
$t142 = $l3 + 8; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$t143 = ((ord($__astroCompiler_M[$t142])) === 0);
if ($t143) { break 1; }
$t144 = $l3 + 9; if ($t144 < 0 || $t144 + 1 > $__astroCompiler_N) __oob($t144);
$t145 = $l3 + 63; $t146 = ord($__astroCompiler_M[$t144]); if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255);
$t147 = $l4 & 1;
if ($t147) { break 2; }
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, 1207511, 6);
$t148 = $l3 + 64; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l4 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = ($l4 === 4294967294);
if ($t149) { break 2; }
$t150 = $l3 + 92; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 28; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 84; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 20; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l3 + 76; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 12; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l3 + 68; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 4; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l0; $t163 = $l4; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
break 7;
} while (false);
do {
$t164 = (($l7 & 255) < 2);
if ($t164) { break 1; }
C7486::f7486(($l3 + 64) & 0xFFFFFFFF, $l2, 41);
$t165 = $l3 + 64; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l4 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = ($l4 === 4294967294);
if ($t166) { break 1; }
$t167 = $l3 + 92; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 28; $t169 = unpack('V', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l3 + 84; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 20; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l3 + 76; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 12; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l3 + 68; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 4; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l0; $t180 = $l4; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
break 7;
} while (false);
C7486::f7486($l0, $l2, 41);
break 6;
} while (false);
$t181 = C8877::f8877(($l3 + 63) & 0xFFFFFFFF, $l2);
do {
$t182 = C9685::f9685($l5, $l1, $l2);
$t183 = ($t182 === 0);
if ($t183) { break 1; }
$t184 = $l0 + 20; $t185 = 2147483648; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0; $t187 = 4294967295; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
break 6;
} while (false);
C7476::f7476(($l3 + 64) & 0xFFFFFFFF, $l2, 58, 0);
do {
$t188 = $l3 + 64; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l4 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = ($l4 === 4294967294);
if ($t189) { break 1; }
$t190 = $l3 + 92; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$t191 = $l0 + 28; $t192 = unpack('V', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$__astroCompiler_M[$t191] = chr($t192 & 255); $__astroCompiler_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroCompiler_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroCompiler_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l3 + 84; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
$t194 = $l0 + 20; $t195 = unpack('P', $__astroCompiler_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
__st64($__astroCompiler_M, $t194, $t195);
$t196 = $l3 + 76; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
$t197 = $l0 + 12; $t198 = unpack('P', $__astroCompiler_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
__st64($__astroCompiler_M, $t197, $t198);
$t199 = $l3 + 68; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
$t200 = $l0 + 4; $t201 = unpack('P', $__astroCompiler_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l0; $t203 = $l4; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
break 6;
} while (false);
C244::f244($l3, $l6);
$t204 = $l3; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = $l3 + 4; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t204)[1], unpack('V', $__astroCompiler_M, $t205)[1]);
do {
$t206 = $l3 + 64; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$l4 = unpack('V', $__astroCompiler_M, $t206)[1];
$t207 = ($l4 === 4294967294);
if ($t207) { break 1; }
$t208 = $l3 + 92; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$t209 = $l0 + 28; $t210 = unpack('V', $__astroCompiler_M, $t208)[1]; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l3 + 84; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
$t212 = $l0 + 20; $t213 = unpack('P', $__astroCompiler_M, $t211)[1]; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
__st64($__astroCompiler_M, $t212, $t213);
$t214 = $l3 + 76; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
$t215 = $l0 + 12; $t216 = unpack('P', $__astroCompiler_M, $t214)[1]; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
__st64($__astroCompiler_M, $t215, $t216);
$t217 = $l3 + 68; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 4; $t219 = unpack('P', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
__st64($__astroCompiler_M, $t218, $t219);
$t220 = $l0; $t221 = $l4; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$__astroCompiler_M[$t220] = chr($t221 & 255); $__astroCompiler_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroCompiler_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroCompiler_M[$t220 + 3] = chr(($t221 >> 24) & 255);
break 6;
} while (false);
$l4 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, 1207517, 9);
do {
$t222 = $l3 + 64; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$l4 = unpack('V', $__astroCompiler_M, $t222)[1];
$t223 = ($l4 === 4294967294);
if ($t223) { break 1; }
$t224 = $l3 + 92; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$t225 = $l0 + 28; $t226 = unpack('V', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$__astroCompiler_M[$t225] = chr($t226 & 255); $__astroCompiler_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroCompiler_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroCompiler_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l3 + 84; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
$t228 = $l0 + 20; $t229 = unpack('P', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__st64($__astroCompiler_M, $t228, $t229);
$t230 = $l3 + 76; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
$t231 = $l0 + 12; $t232 = unpack('P', $__astroCompiler_M, $t230)[1]; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
__st64($__astroCompiler_M, $t231, $t232);
$t233 = $l3 + 68; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
$t234 = $l0 + 4; $t235 = unpack('P', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
__st64($__astroCompiler_M, $t234, $t235);
$t236 = $l0; $t237 = $l4; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$__astroCompiler_M[$t236] = chr($t237 & 255); $__astroCompiler_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroCompiler_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroCompiler_M[$t236 + 3] = chr(($t237 >> 24) & 255);
break 4;
} while (false);
C244::f244(($l3 + 24) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t238 = $l3 + 24; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l3 + 28; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
C8874::f8874(($l3 + 64) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t238)[1], unpack('V', $__astroCompiler_M, $t239)[1]);
do {
$t240 = $l3 + 64; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l4 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = ($l4 === 4294967294);
if ($t241) { break 1; }
$t242 = $l3 + 92; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 28; $t244 = unpack('V', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l3 + 84; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 20; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l3 + 76; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
$t249 = $l0 + 12; $t250 = unpack('P', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
__st64($__astroCompiler_M, $t249, $t250);
$t251 = $l3 + 68; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l0 + 4; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l0; $t255 = $l4; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
break 4;
} while (false);
C7486::f7486($l0, $l2, 41);
break 3;
} while (false);
$t256 = $l0; $t257 = 4294967294; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
break 2;
} while (false);
$t258 = $l0; $t259 = 4294967294; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$__astroCompiler_M[$t258] = chr($t259 & 255); $__astroCompiler_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroCompiler_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroCompiler_M[$t258 + 3] = chr(($t259 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
