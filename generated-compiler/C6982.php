<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6982 {
public static function f6982($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C6937::f6937(($l2 + 16) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C6966::f6966(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((unpack('V', $__astroCompiler_M, $t4)[1]) & 1) === 0);
if ($t5) { break 1; }
do {
$t6 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t6) { break 1; }
do {
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t8) { break 1; }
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
do {
$t9 = ($l4 + 4294967263) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 22; } elseif ($t9 === 2) { break 4; } elseif ($t9 === 3) { break 5; } elseif ($t9 === 4) { break 6; } elseif ($t9 === 5) { break 2; } elseif ($t9 === 6) { break 22; } elseif ($t9 === 7) { break 23; } elseif ($t9 === 8) { break 23; } elseif ($t9 === 9) { break 7; } elseif ($t9 === 10) { break 8; } elseif ($t9 === 11) { break 9; } elseif ($t9 === 12) { break 23; } elseif ($t9 === 13) { break 10; } elseif ($t9 === 14) { break 23; } elseif ($t9 === 15) { break 22; } elseif ($t9 === 16) { break 22; } elseif ($t9 === 17) { break 22; } elseif ($t9 === 18) { break 22; } elseif ($t9 === 19) { break 22; } elseif ($t9 === 20) { break 22; } elseif ($t9 === 21) { break 22; } elseif ($t9 === 22) { break 22; } elseif ($t9 === 23) { break 22; } elseif ($t9 === 24) { break 22; } elseif ($t9 === 25) { break 11; } elseif ($t9 === 26) { break 12; } elseif ($t9 === 27) { break 13; } elseif ($t9 === 28) { break 14; } elseif ($t9 === 29) { break 15; } elseif ($t9 === 30) { break 16; } elseif ($t9 === 31) { break 17; } else { break 1; }
} while (false);
do {
$t10 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t10 === 0) { break 23; } elseif ($t10 === 1) { break 23; } elseif ($t10 === 2) { break 23; } elseif ($t10 === 3) { break 18; } elseif ($t10 === 4) { break 22; } elseif ($t10 === 5) { break 20; } else { break 1; }
} while (false);
$t11 = ($l4 + 4294967173) & 0xFFFFFFFF;
if ($t11 === 0) { break 22; } elseif ($t11 === 1) { break 22; } elseif ($t11 === 2) { break 22; } elseif ($t11 === 3) { break 18; } else { break 21; }
} while (false);
$t12 = ($l5 === 38);
if ($t12) { break 21; }
break 20;
} while (false);
$t13 = ($l5 === 33);
if ($t13) { break 20; }
break 19;
} while (false);
$t14 = ($l5 === 35);
if ($t14) { break 19; }
break 18;
} while (false);
$t15 = ($l5 === 36);
if ($t15) { break 18; }
break 17;
} while (false);
$t16 = ($l5 === 37);
if ($t16) { break 17; }
break 16;
} while (false);
$t17 = ($l5 === 42);
if ($t17) { break 16; }
break 15;
} while (false);
$t18 = ($l5 === 43);
if ($t18) { break 15; }
break 14;
} while (false);
$t19 = ($l5 === 44);
if ($t19) { break 14; }
break 13;
} while (false);
$t20 = ($l5 === 46);
if ($t20) { break 13; }
break 12;
} while (false);
$t21 = ($l5 === 58);
if ($t21) { break 12; }
break 11;
} while (false);
$t22 = ($l5 === 59);
if ($t22) { break 11; }
break 10;
} while (false);
$t23 = ($l5 === 60);
if ($t23) { break 10; }
break 9;
} while (false);
$t24 = ($l5 === 61);
if ($t24) { break 9; }
break 8;
} while (false);
$t25 = ($l5 === 62);
if ($t25) { break 8; }
break 7;
} while (false);
$t26 = ($l5 === 63);
if ($t26) { break 7; }
break 6;
} while (false);
$t27 = ($l5 === 64);
if ($t27) { break 6; }
break 5;
} while (false);
$t28 = ($l5 === 94);
if ($t28) { break 5; }
break 4;
} while (false);
$t29 = ($l5 === 126);
if ($t29) { break 4; }
break 3;
} while (false);
$t30 = ($l5 === 96);
if ($t30) { break 3; }
break 2;
} while (false);
do {
$l5 = ($l4 + 4294967256) & 0xFFFFFFFF;
$t31 = ($l5 > 7);
if ($t31) { break 1; }
$t32 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 163;
if ($t32) { break 3; }
} while (false);
$t33 = ((($l4 + 4294967205) & 0xFFFFFFFF) < 3);
if ($t33) { break 2; }
$t34 = ((($l4 + 4294967173) & 0xFFFFFFFF) < 3);
if ($t34) { break 2; }
} while (false);
$l5 = 8;
do {
$t35 = $l1 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l1 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ($l6 >= (unpack('V', $__astroCompiler_M, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (((unpack('V', $__astroCompiler_M, $t38)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l5 = 67848 >> ((((ord($__astroCompiler_M[$t39])) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
C6938::f6938($l1);
$t40 = $l0 + 12; $t41 = $l5; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l0 + 8; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 56; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l4 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; $t47 = ($l4 + (unpack('V', $__astroCompiler_M, $t45)[1])) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = ($l4 + $l3) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = $l1 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l4 = unpack('V', $__astroCompiler_M, $t50)[1];
do {
do {
$t51 = C6920::f6920($l1, 92);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
C6953::f6953(($l2 + 28) & 0xFFFFFFFF, $l1, $l3);
$t53 = $l2 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l5 = unpack('V', $__astroCompiler_M, $t53)[1];
do {
$t54 = $l2 + 40; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l6 = ord($__astroCompiler_M[$t54]);
$t55 = ($l6 !== 254);
if ($t55) { break 1; }
$t56 = $l0 + 12; $t57 = 254; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l0; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 4;
} while (false);
$t60 = $l2 + 41; if ($t60 < 0 || $t60 + 2 > $__astroCompiler_N) __oob($t60);
$t61 = $l2 + 44; $t62 = (ord($__astroCompiler_M[$t60]) | (ord($__astroCompiler_M[$t60 + 1]) << 8)); if ($t61 < 0 || $t61 + 2 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l2 + 43; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 46; $t65 = ord($__astroCompiler_M[$t63]); if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
do {
$t66 = ($l6 === 255);
if ($t66) { break 1; }
$t67 = $l2 + 32; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$l8 = unpack('P', $__astroCompiler_M, $t67)[1];
$t68 = $l0 + 12; $t69 = $l6; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l8; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l0; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 44; if ($t74 < 0 || $t74 + 2 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 13; $t76 = (ord($__astroCompiler_M[$t74]) | (ord($__astroCompiler_M[$t74 + 1]) << 8)); if ($t75 < 0 || $t75 + 2 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255);
$t77 = $l2 + 46; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 15; $t79 = ord($__astroCompiler_M[$t77]); if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
break 4;
} while (false);
C6937::f6937($l2, $l1);
do {
$t80 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = ((unpack('V', $__astroCompiler_M, $t80)[1]) !== 1);
if ($t81) { break 1; }
do {
do {
$t82 = $l2 + 4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$l7 = ((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5;
$l6 = ($l7 + 4294967263) & 0xFFFFFFFF;
$t83 = ($l6 > 31);
if ($t83) { break 1; }
$t84 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 3187677237;
if ($t84) { break 2; }
} while (false);
$t85 = ($l7 === 126);
if ($t85) { break 1; }
$t86 = ($l7 !== 96);
if ($t86) { break 2; }
} while (false);
C6938::f6938($l1);
$t87 = $l0 + 12; $t88 = 2; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = $l0 + 8; $t90 = $l5; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 56; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l4 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l1 + 24; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 4; $t94 = ($l4 + (unpack('V', $__astroCompiler_M, $t92)[1])) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = ($l4 + $l3) & 0xFFFFFFFF; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 4;
} while (false);
$t97 = C6920::f6920($l1, 98);
$t98 = $t97;
if ($t98) { break 2; }
$t99 = $l1 + 24; $t100 = $l3; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l0 + 12; $t104 = 255; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
break 2;
} while (false);
$t105 = $l0 + 12; $t106 = 7; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l0 + 8; $t108 = 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l1 + 56; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l4 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l1 + 24; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 4; $t112 = ($l4 + (unpack('V', $__astroCompiler_M, $t110)[1])) & 0xFFFFFFFF; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0; $t114 = ($l4 + $l3) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
