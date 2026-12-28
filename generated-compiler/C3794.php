<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3794 {
public static function f3794($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = C3979::f3979(($l0 + 48) & 0xFFFFFFFF);
$l5 = $t0;
$t1 = ($l5 + 4294967186) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 9; } elseif ($t1 === 2) { break 9; } elseif ($t1 === 3) { break 9; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 5; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 6; } else { break 1; }
} while (false);
do {
do {
do {
do {
do {
$t2 = ($l5 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 23; } elseif ($t2 === 1) { break 13; } elseif ($t2 === 2) { break 13; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l5 + 4294967198) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 13; } elseif ($t3 === 2) { break 13; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 5; } else { break 1; }
} while (false);
$t4 = ((($l5 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t4) { break 22; }
$t5 = ($l5 === 34);
if ($t5) { break 2; }
$t6 = ($l5 === 39);
if ($t6) { break 2; }
$t7 = ($l5 === 48);
if ($t7) { break 11; }
$t8 = ($l5 === 92);
if ($t8) { break 2; }
$t9 = ($l5 !== 4294967295);
if ($t9) { break 12; }
$t10 = $l0 + 64; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C3777::f3777(unpack('V', $__astroCompiler_M, $t10)[1], ((unpack('V', $__astroCompiler_M, $t11)[1]) - (unpack('V', $__astroCompiler_M, $t12)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t13);
break 22;
} while (false);
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 52; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l1 === (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 21; }
$t17 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 10);
if ($t18) { break 21; }
$t19 = $l0 + 56; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 21;
} while (false);
do {
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l0 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ($l0 !== (unpack('V', $__astroCompiler_M, $t22)[1]));
if ($t23) { break 1; }
C7217::f7217($l1);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l0 = unpack('V', $__astroCompiler_M, $t24)[1];
} while (false);
$t25 = $l0; $t26 = $l5; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l1 + 4; $t29 = ((unpack('V', $__astroCompiler_M, $t27)[1]) + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 20;
} while (false);
do {
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l0 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ($l0 !== (unpack('V', $__astroCompiler_M, $t31)[1]));
if ($t32) { break 1; }
C7217::f7217($l1);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l0 = unpack('V', $__astroCompiler_M, $t33)[1];
} while (false);
$t34 = $l0; $t35 = 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1 + 4; $t38 = ((unpack('V', $__astroCompiler_M, $t36)[1]) + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 19;
} while (false);
do {
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l0 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l1 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ($l0 !== (unpack('V', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 1; }
C7217::f7217($l1);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l0 = unpack('V', $__astroCompiler_M, $t42)[1];
} while (false);
$t43 = $l0; $t44 = 12; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l1 + 4; $t47 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 18;
} while (false);
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l0 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ($l0 !== (unpack('V', $__astroCompiler_M, $t49)[1]));
if ($t50) { break 1; }
C7217::f7217($l1);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l0 = unpack('V', $__astroCompiler_M, $t51)[1];
} while (false);
$t52 = $l0; $t53 = 10; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l1 + 4; $t56 = ((unpack('V', $__astroCompiler_M, $t54)[1]) + 1) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 17;
} while (false);
do {
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l0 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = ($l0 !== (unpack('V', $__astroCompiler_M, $t58)[1]));
if ($t59) { break 1; }
C7217::f7217($l1);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l0 = unpack('V', $__astroCompiler_M, $t60)[1];
} while (false);
$t61 = $l0; $t62 = 13; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l1 + 4; $t65 = ((unpack('V', $__astroCompiler_M, $t63)[1]) + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 16;
} while (false);
do {
$t66 = $l1 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l0 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l1 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = ($l0 !== (unpack('V', $__astroCompiler_M, $t67)[1]));
if ($t68) { break 1; }
C7217::f7217($l1);
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l0 = unpack('V', $__astroCompiler_M, $t69)[1];
} while (false);
$t70 = $l0; $t71 = 9; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$t72 = $l1 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l1 + 4; $t74 = ((unpack('V', $__astroCompiler_M, $t72)[1]) + 1) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 15;
} while (false);
do {
$t75 = $l1 + 4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l0 = unpack('V', $__astroCompiler_M, $t75)[1];
$t76 = $l1 + 8; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ($l0 !== (unpack('V', $__astroCompiler_M, $t76)[1]));
if ($t77) { break 1; }
C7217::f7217($l1);
$t78 = $l1 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l0 = unpack('V', $__astroCompiler_M, $t78)[1];
} while (false);
$t79 = $l0; $t80 = 11; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$t82 = $l1 + 4; $t83 = ((unpack('V', $__astroCompiler_M, $t81)[1]) + 1) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 14;
} while (false);
C4512::f4512(($l4 + 32) & 0xFFFFFFFF, $l0);
$l2 = 1;
do {
$t84 = $l4 + 32; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = ((unpack('V', $__astroCompiler_M, $t84)[1]) !== 1);
if ($t85) { break 1; }
$t86 = $l4 + 36; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l6 = unpack('V', $__astroCompiler_M, $t86)[1];
C4512::f4512(($l4 + 24) & 0xFFFFFFFF, $l0);
$l2 = 1;
$t87 = $l4 + 24; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = (((unpack('V', $__astroCompiler_M, $t87)[1]) & 1) === 0);
if ($t88) { break 1; }
$t89 = $l4 + 28; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l5 = (unpack('V', $__astroCompiler_M, $t89)[1]) | (($l6 << (4 & 31)) & 0xFFFFFFFF);
$l2 = 0;
} while (false);
do {
$t90 = $l2;
if ($t90) { break 1; }
$t91 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t91) { break 1; }
$t92 = ($l5 === 4294967295);
if ($t92) { break 1; }
do {
$t93 = ($l5 < 128);
if ($t93) { break 1; }
$t94 = $l4 + 44; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
C3503::f3503(($l4 + 16) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t96 = $l4 + 16; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$l3 = unpack('V', $__astroCompiler_M, $t96)[1];
do {
$t97 = $l1 + 8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l5 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l4 + 20; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l0 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = ((((unpack('V', $__astroCompiler_M, $t97)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t100) { break 1; }
C7213::f7213($l1, $l0);
$t101 = $l1 + 4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l5 = unpack('V', $__astroCompiler_M, $t101)[1];
} while (false);
do {
$t102 = ($l0 === 0);
if ($t102) { break 1; }
__copy($__astroCompiler_M, $l5, $l3, $l0);
} while (false);
$t103 = $l1 + 4; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l1 + 4; $t105 = ((unpack('V', $__astroCompiler_M, $t103)[1]) + $l0) & 0xFFFFFFFF; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 15;
} while (false);
do {
$t106 = $l1 + 4; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l0 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = $l1 + 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = ($l0 !== (unpack('V', $__astroCompiler_M, $t107)[1]));
if ($t108) { break 1; }
C7217::f7217($l1);
$t109 = $l1 + 4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l0 = unpack('V', $__astroCompiler_M, $t109)[1];
} while (false);
$t110 = $l0; $t111 = $l5; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
$t112 = $l1 + 4; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l1 + 4; $t114 = ((unpack('V', $__astroCompiler_M, $t112)[1]) + 1) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 14;
} while (false);
$t115 = $l3; $t116 = 0; if ($t115 < 0 || $t115 + 1 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255);
break 13;
} while (false);
C4524::f4524($l0, $l1, $l3);
break 12;
} while (false);
do {
$t117 = $l0 + 56; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l6 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l0 + 52; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = ($l6 === (unpack('V', $__astroCompiler_M, $t118)[1]));
if ($t119) { break 1; }
$t120 = $l6; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$t121 = (((((ord($__astroCompiler_M[$t120])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t121) { break 3; }
} while (false);
do {
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l0 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l1 + 8; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = ($l0 !== (unpack('V', $__astroCompiler_M, $t123)[1]));
if ($t124) { break 1; }
C7217::f7217($l1);
$t125 = $l1 + 4; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l0 = unpack('V', $__astroCompiler_M, $t125)[1];
} while (false);
$t126 = $l0; $t127 = 0; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
$t128 = $l1 + 4; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = $l1 + 4; $t130 = ((unpack('V', $__astroCompiler_M, $t128)[1]) + 1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 11;
} while (false);
$t131 = (($l5 & 4294967288) === 48);
if ($t131) { break 3; }
$t132 = ($l5 !== 48);
if ($t132) { break 2; }
$t133 = $l2;
if ($t133) { break 8; }
break 9;
} while (false);
$t134 = $l2;
if ($t134) { break 7; }
$l2 = 48;
$l3 = 0;
break 3;
} while (false);
do {
$t135 = ($l2 === 0);
if ($t135) { break 1; }
$t136 = ((($l5 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t136) { break 5; }
} while (false);
$t137 = ($l5 < 128);
if ($t137) { break 7; }
$t138 = $l4 + 44; $t139 = 0; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
C3503::f3503(($l4 + 8) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t140 = $l4 + 8; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l3 = unpack('V', $__astroCompiler_M, $t140)[1];
do {
$t141 = $l1 + 8; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$t142 = $l1 + 4; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l5 = unpack('V', $__astroCompiler_M, $t142)[1];
$t143 = $l4 + 12; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l0 = unpack('V', $__astroCompiler_M, $t143)[1];
$t144 = ((((unpack('V', $__astroCompiler_M, $t141)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t144) { break 1; }
C7213::f7213($l1, $l0);
$t145 = $l1 + 4; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l5 = unpack('V', $__astroCompiler_M, $t145)[1];
} while (false);
do {
$t146 = ($l0 === 0);
if ($t146) { break 1; }
__copy($__astroCompiler_M, $l5, $l3, $l0);
} while (false);
$t147 = $l1 + 4; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$t148 = $l1 + 4; $t149 = ((unpack('V', $__astroCompiler_M, $t147)[1]) + $l0) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
break 8;
} while (false);
$t150 = $l2;
if ($t150) { break 2; }
$l3 = ($l5 + 4294967248) & 0xFFFFFFFF;
$l2 = $l5;
$t151 = $l0 + 56; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l6 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = $l0 + 52; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = ($l6 === (unpack('V', $__astroCompiler_M, $t152)[1]));
if ($t153) { break 4; }
} while (false);
$t154 = $l6; if ($t154 < 0 || $t154 + 1 > $__astroCompiler_N) __oob($t154);
$t155 = (((ord($__astroCompiler_M[$t154])) & 248) !== 48);
if ($t155) { break 3; }
$t156 = C3776::f3776($l0);
$l3 = ((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t156) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$t157 = ($l5 > 51);
if ($t157) { break 3; }
$t158 = $l0 + 56; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l5 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = $l0 + 52; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = ($l5 === (unpack('V', $__astroCompiler_M, $t159)[1]));
if ($t160) { break 3; }
$t161 = $l5; if ($t161 < 0 || $t161 + 1 > $__astroCompiler_N) __oob($t161);
$t162 = (((ord($__astroCompiler_M[$t161])) & 248) !== 48);
if ($t162) { break 3; }
$t163 = C3776::f3776($l0);
$l3 = __s8_32((((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t163) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF) & 255);
$t164 = (__s32($l3) > __s32(4294967295));
if ($t164) { break 3; }
$l5 = $l3 & 191;
$l3 = ($l2 + 4294967184) & 0xFFFFFFFF;
do {
$t165 = $l1 + 8; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$t166 = $l1 + 4; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l0 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = ((((unpack('V', $__astroCompiler_M, $t165)[1]) - $l0) & 0xFFFFFFFF) > 1);
if ($t167) { break 1; }
C7213::f7213($l1, 2);
$t168 = $l1 + 4; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$l0 = unpack('V', $__astroCompiler_M, $t168)[1];
} while (false);
$t169 = $l0 + 1; $t170 = $l5; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255);
$t171 = $l0; $t172 = $l3; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255);
$t173 = $l1 + 4; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = $l1 + 4; $t175 = ((unpack('V', $__astroCompiler_M, $t173)[1]) + 2) & 0xFFFFFFFF; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 6;
} while (false);
$t176 = ($l5 === 48);
if ($t176) { break 3; }
} while (false);
$t177 = $l3; $t178 = 0; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
break 4;
} while (false);
do {
$t179 = $l1 + 4; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$l0 = unpack('V', $__astroCompiler_M, $t179)[1];
$t180 = $l1 + 8; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$t181 = ($l0 !== (unpack('V', $__astroCompiler_M, $t180)[1]));
if ($t181) { break 1; }
C7217::f7217($l1);
$t182 = $l1 + 4; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$l0 = unpack('V', $__astroCompiler_M, $t182)[1];
} while (false);
$t183 = $l0; $t184 = $l3; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255);
$t185 = $l1 + 4; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$t186 = $l1 + 4; $t187 = ((unpack('V', $__astroCompiler_M, $t185)[1]) + 1) & 0xFFFFFFFF; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
break 3;
} while (false);
$t188 = $l0 + 56; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l2 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = $l0 + 52; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$t190 = ($l2 === (unpack('V', $__astroCompiler_M, $t189)[1]));
if ($t190) { break 1; }
$t191 = $l2; if ($t191 < 0 || $t191 + 1 > $__astroCompiler_N) __oob($t191);
$t192 = (((((ord($__astroCompiler_M[$t191])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t192) { break 1; }
$t193 = C3776::f3776($l0);
$t194 = $l3; $t195 = 0; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255);
break 2;
} while (false);
do {
$t196 = $l1 + 4; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$l0 = unpack('V', $__astroCompiler_M, $t196)[1];
$t197 = $l1 + 8; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$t198 = ($l0 !== (unpack('V', $__astroCompiler_M, $t197)[1]));
if ($t198) { break 1; }
C7217::f7217($l1);
$t199 = $l1 + 4; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l0 = unpack('V', $__astroCompiler_M, $t199)[1];
} while (false);
$t200 = $l0; $t201 = $l5; if ($t200 < 0 || $t200 + 1 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255);
$t202 = $l1 + 4; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$t203 = $l1 + 4; $t204 = ((unpack('V', $__astroCompiler_M, $t202)[1]) + 1) & 0xFFFFFFFF; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
