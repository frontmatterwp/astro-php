<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4882 {
public static function f4882($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l13 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 8; $t2 = $l13; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l0; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l14 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l2; $t5 = $l14; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$l3 = ($l1 + 160) & 0xFFFFFFFF;
$l4 = ($l1 + 316) & 0xFFFFFFFF;
$t6 = $l1 + 316; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 320; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = (((unpack('V', $__astroCompiler_M, $t6)[1]) - (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF) >> (4 & 31);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$l7 = ($l13 & 0xFFFFFFFF);
$l8 = ($l14 & 0xFFFFFFFF);
$t8 = $l2 + 14; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l9 = ord($__astroCompiler_M[$t8]);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 11; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l0 = ord($__astroCompiler_M[$t10]);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = $l2 + 16; $t12 = $l8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l10 + 28; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l11 = ord($__astroCompiler_M[$t13]);
$t14 = $l2 + 17; $t15 = $l11; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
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
$l0 = $l0 & 255;
$t16 = C4883::f4883(($l2 + 16) & 0xFFFFFFFF);
$t17 = ($l0 >= ($t16 & 255));
if ($t17) { break 1; }
$t18 = $l2 + 9; $t19 = $l11; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 8; $t21 = $l8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
break 2;
} while (false);
do {
do {
$t22 = $l7 & 1;
if ($t22) { break 1; }
$t23 = $l2 + 9; $t24 = $l11; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l2 + 8; $t26 = $l8; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
break 2;
} while (false);
$t27 = C4883::f4883($l6);
$l12 = $t27;
$t28 = $l2 + 9; $t29 = $l11; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l2 + 8; $t31 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = ($l0 === ($l12 & 255));
if ($t32) { break 2; }
} while (false);
$t33 = $l2 + 10; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$l0 = $l8;
break 2;
} while (false);
do {
do {
$t35 = $l8;
if ($t35) { break 1; }
$t36 = ($l11 === 20);
if ($t36) { break 2; }
} while (false);
$t37 = $l2 + 10; $t38 = 0; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l8 & 1;
if ($t39) { break 3; }
break 4;
} while (false);
$l12 = $l9 & 1;
$t40 = $l2 + 10; $t41 = $l12; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$l0 = 0;
$t42 = ($l12 === 0);
if ($t42) { break 4; }
} while (false);
C4747::f4747($l3, 40);
$l9 = $l9 & 6;
$t43 = $l2 + 14; $t44 = $l9; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = (($l0 & 1) === 0);
if ($t45) { break 2; }
} while (false);
$l0 = 6;
$l12 = 1;
do {
do {
$t46 = $l11;
if ($t46 === 0) { break 12; } elseif ($t46 === 1) { break 1; } elseif ($t46 === 2) { break 2; } else { break 12; }
} while (false);
$l0 = 7;
break 11;
} while (false);
$l0 = 5;
break 10;
} while (false);
$l0 = 11;
$l12 = 0;
$t47 = $l11;
if ($t47 === 0) { break 9; } elseif ($t47 === 1) { break 9; } elseif ($t47 === 2) { break 9; } elseif ($t47 === 3) { break 9; } elseif ($t47 === 4) { break 1; } elseif ($t47 === 5) { break 1; } elseif ($t47 === 6) { break 1; } elseif ($t47 === 7) { break 1; } elseif ($t47 === 8) { break 2; } elseif ($t47 === 9) { break 2; } elseif ($t47 === 10) { break 3; } elseif ($t47 === 11) { break 3; } elseif ($t47 === 12) { break 3; } elseif ($t47 === 13) { break 4; } elseif ($t47 === 14) { break 5; } elseif ($t47 === 15) { break 5; } elseif ($t47 === 16) { break 5; } elseif ($t47 === 17) { break 6; } elseif ($t47 === 18) { break 7; } elseif ($t47 === 19) { break 8; } elseif ($t47 === 20) { break 1; } elseif ($t47 === 21) { break 1; } else { break 9; }
} while (false);
$l0 = 12;
$l12 = 0;
break 8;
} while (false);
$l0 = 14;
break 7;
} while (false);
$l0 = 15;
break 6;
} while (false);
$l0 = 16;
break 5;
} while (false);
$l0 = 13;
break 4;
} while (false);
$l0 = 8;
break 3;
} while (false);
$l0 = 9;
break 2;
} while (false);
$l0 = 10;
} while (false);
$t48 = $l2 + 13; $t49 = $l0; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l2 + 12; $t51 = $l0; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
do {
$t52 = C4883::f4883($l6);
$t53 = (($t52 & 255) !== 17);
if ($t53) { break 1; }
$l0 = 17;
$t54 = $l2 + 12; $t55 = 17; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
} while (false);
do {
$t56 = C4883::f4883($l6);
$l7 = $t56 & 255;
$t57 = ($l7 > 16);
if ($t57) { break 1; }
$t58 = $l2 + 13; $t59 = $l7; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
} while (false);
do {
do {
$t60 = ($l12 === 0);
if ($t60) { break 1; }
$t61 = ($l11 !== 2);
if ($t61) { break 2; }
do {
$t62 = C6160::f6160(($l10 + 8) & 0xFFFFFFFF);
$l11 = $t62;
$t63 = $l11; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = ((ord($__astroCompiler_M[$t63])) !== 21);
if ($t64) { break 1; }
$t65 = $l11 + 4; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = (unpack('V', $__astroCompiler_M, $t65)[1]) + 28; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ((ord($__astroCompiler_M[$t66])) === 2);
if ($t67) { break 1; }
$l0 = 18;
$t68 = $l2 + 12; $t69 = 18; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
} while (false);
$t70 = C6160::f6160(($l10 + 16) & 0xFFFFFFFF);
$l11 = $t70;
$t71 = $l11; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = ((ord($__astroCompiler_M[$t71])) !== 21);
if ($t72) { break 2; }
$t73 = $l11 + 4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = (unpack('V', $__astroCompiler_M, $t73)[1]) + 28; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$t75 = ((ord($__astroCompiler_M[$t74])) === 2);
if ($t75) { break 2; }
$t76 = $l2 + 13; $t77 = 18; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255);
break 2;
} while (false);
$t78 = ($l11 !== 13);
if ($t78) { break 1; }
do {
$t79 = C6160::f6160(($l10 + 8) & 0xFFFFFFFF);
$t80 = $t79; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l11 = ord($__astroCompiler_M[$t80]);
$t81 = ($l11 === 2);
if ($t81) { break 1; }
$t82 = ($l11 !== 28);
if ($t82) { break 2; }
} while (false);
$l0 = 21;
$t83 = $l2 + 12; $t84 = 21; if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255);
} while (false);
do {
do {
do {
do {
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t85 = C6160::f6160($l10);
$l11 = $t85;
$t86 = $l11; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$t87 = ((ord($__astroCompiler_M[$t86])) !== 31);
if ($t87) { break 1; }
$t88 = $l11 + 4; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C4884::f4884(unpack('V', $__astroCompiler_M, $t88)[1], $l1, 0, 0);
break 2;
} while (false);
$l12 = 0;
$t89 = C6160::f6160($l10);
$l10 = $t89;
$t90 = $l10; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$l11 = ord($__astroCompiler_M[$t90]);
$t91 = ($l11 === 14);
if ($t91) { break 3; }
$t92 = ($l11 === 21);
if ($t92) { break 2; }
C4759::f4759($l10, $l1, $l0, $l9);
} while (false);
C4881::f4881($l2, $l1);
$l10 = ((($l2 + 16) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t93 = $l1 + 316; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l0 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l1 + 320; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l8 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = ($l0 === $l8);
if ($t95) { break 1; }
$t96 = (((((($l0 - $l8) & 0xFFFFFFFF) >> (4 & 31)) + 4294967295) & 0xFFFFFFFF) >= $l5);
if ($t96) { break 2; }
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l8 = ($l0 + 4294967280) & 0xFFFFFFFF;
$t97 = $l4; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
do {
$t99 = $l8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l8 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = ($l8 !== 2);
if ($t100) { break 1; }
C11809::f11809(1140728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 4294967284) & 0xFFFFFFFF;
$t101 = $l0; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l10; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l0 + 8; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l10 + 8; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 16; $t108 = $l8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
C4881::f4881(($l2 + 16) & 0xFFFFFFFF, $l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 1;
} while (false);
$t109 = $l10 + 4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l10 = unpack('V', $__astroCompiler_M, $t109)[1];
do {
do {
$t110 = $l1 + 316; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l11 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l1 + 324; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = ($l11 === (unpack('V', $__astroCompiler_M, $t111)[1]));
if ($t112) { break 1; }
$t113 = $l2 + 8; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l11 + 8; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l2; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l11; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l4; $t120 = ($l11 + 16) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
break 2;
} while (false);
C4864::f4864($l4, $l2);
} while (false);
$t121 = $l2 + 12; $t122 = 0; if ($t121 < 0 || $t121 + 2 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255);
$t123 = $l2 + 11; $t124 = $l0; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255);
$t125 = $l2 + 10; $t126 = 0; if ($t125 < 0 || $t125 + 1 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255);
$t127 = $l2 + 4; $t128 = $l10; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l2; $t130 = $l12; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$l7 = $l8;
$l8 = $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
