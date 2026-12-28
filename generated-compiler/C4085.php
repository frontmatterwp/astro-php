<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4085 {
public static function f4085($l0, $l1, $l2) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('P', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = (((((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 1; }
} while (false);
C11769::f11769(1115272, 129, 1115336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
C4099::f4099(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l6 < 32);
if ($t6) { break 1; }
$l6 = (($l6 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t7 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l6 < (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l5 + 16; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = C7214::f7214($l4, 4, 32);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 3; }
} while (false);
$t13 = $l3 + 72; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l6 + 24; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 64; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l6 + 16; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 56; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l6 + 8; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 48; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l6; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$l2 = 1;
$l7 = 4;
$l8 = 0;
$l9 = 0;
$l10 = 1;
break 4;
} while (false);
do {
do {
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l6 < 8);
if ($t29) { break 1; }
$l6 = (($l6 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t30 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ($l6 < (unpack('V', $__astroCompiler_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l4 + 16; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = C7214::f7214($l5, 4, 8);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l3 + 28; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 20; $t39 = 4294967296; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l3 + 16; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
do {
do {
$t42 = $l1 + 544; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l5 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l5 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l4 + 16; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l6 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l6 < 64);
if ($t45) { break 1; }
$l6 = (($l6 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t46 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ($l6 < (unpack('V', $__astroCompiler_M, $t46)[1]));
if ($t47) { break 1; }
$t48 = $l4 + 16; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = C7214::f7214($l5, 4, 64);
$l6 = $t50;
$t51 = ($l6 === 0);
if ($t51) { break 2; }
} while (false);
$t52 = $l3 + 44; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 36; $t55 = 8589934592; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 32; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C4099::f4099(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t58 = $l1 + 553; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l6 = ord($__astroCompiler_M[$t58]);
$t59 = $l1 + 553; $t60 = $l6 | 1; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255);
C4047::f4047(($l3 + 8) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l4 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l3 + 8; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l5 = ord($__astroCompiler_M[$t62]);
$t63 = $l1 + 553; $t64 = $l6; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
C3555::f3555(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
C4027::f4027($l1);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t65 = $l1 + 312; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = unpack('V', $__astroCompiler_M, $t65)[1];
if ($t66) { break 3; }
do {
do {
do {
$t67 = $l1 + 296; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) + 4294967132) & 0xFFFFFFFF;
if ($t68 === 0) { break 2; } elseif ($t68 === 1) { break 3; } else { break 1; }
} while (false);
C3552::f3552($l1, 165);
break 5;
} while (false);
C4099::f4099(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t69 = $l1 + 553; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$l6 = ord($__astroCompiler_M[$t69]);
$t70 = $l1 + 553; $t71 = $l6 | 1; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
C4047::f4047($l3, $l1);
$t72 = $l3 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l3; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l5 = ord($__astroCompiler_M[$t73]);
$t74 = $l1 + 553; $t75 = $l6; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
C3555::f3555(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
C4027::f4027($l1);
continue 2;
} while (false);
break;
}
C4099::f4099(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = $l3 + 28; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l3 + 24; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l8 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l3 + 20; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l9 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 16; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l7 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l3 + 44; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l3 + 40; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l2 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l3 + 36; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l10 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l3 + 32; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = unpack('V', $__astroCompiler_M, $t83)[1];
} while (false);
$t84 = $l0 + 40; $t85 = 4294967295; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 36; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 32; $t89 = $l8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 28; $t91 = $l9; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 24; $t93 = $l7; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 20; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 16; $t97 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 12; $t99 = $l10; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 8; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l11; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 548; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 4; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
