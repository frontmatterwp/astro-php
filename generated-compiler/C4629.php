<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4629 {
public static function f4629($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 112; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 104; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 116; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('P', $__astroCompiler_M, $t7)[1];
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l5 = (((unpack('P', $__astroCompiler_M, $t8)[1]) & 0xFFFFFFFF)) & 255;
$t9 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 5; } else { break 1; }
} while (false);
$t10 = ($l5 === 167);
if ($t10) { break 2; }
$t11 = ($l5 === 0);
if ($t11) { break 7; }
$t12 = ($l5 === 132);
if ($t12) { break 7; }
} while (false);
C3970::f3970(($l3 + 144) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 144; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('P', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 152; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('P', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 296; $t16 = $l9; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l1 + 288; $t18 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = (($l9 & 0xFFFFFFFF)) & 255;
if ($t19) { continue 4; }
break 6;
} while (false);
$t20 = C3969::f3969($l1);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, 0, $t20);
continue 3;
} while (false);
C3604::f3604($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l6 = ((unpack('P', $__astroCompiler_M, $t21)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t22 = ($l7 === 130);
if ($t22) { break 1; }
do {
$t23 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t23) { break 1; }
$t24 = ($l7 !== 96);
if ($t24) { break 5; }
C4622::f4622(($l3 + 88) & 0xFFFFFFFF, $l1, $l5);
do {
$t25 = $l3 + 88; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l5 = ord($__astroCompiler_M[$t25]);
$t26 = ($l5 === 255);
if ($t26) { break 1; }
$t27 = $l3 + 92; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t27)[1]);
continue 5;
} while (false);
C3970::f3970(($l3 + 144) & 0xFFFFFFFF, $l1);
$t28 = $l3 + 144; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('P', $__astroCompiler_M, $t28)[1];
$t29 = $l3 + 152; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l8; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
continue 4;
} while (false);
$t34 = $l1 + 304; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l8 = unpack('P', $__astroCompiler_M, $t35)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t36 = $l3 + 144; $t37 = ((unpack('V', $__astroCompiler_M, $t34)[1]) + $l6) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 148; $t39 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = C3936::f3936(($l3 + 144) & 0xFFFFFFFF, 1117684);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = C3978::f3978($l1, $l5, 1);
$l5 = $t42;
break 2;
} while (false);
C4621::f4621(($l3 + 80) & 0xFFFFFFFF, $l1, $l5, 1);
$t43 = $l3 + 84; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
} while (false);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, 1, $l5);
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = ord($__astroCompiler_M[$t44]);
if ($t45) { continue 3; }
$t46 = C3948::f3948($l4);
$t47 = $l3 + 144; $t48 = $t46; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C3760::f3760(($l3 + 144) & 0xFFFFFFFF);
C3982::f3982(($l3 + 144) & 0xFFFFFFFF, $l1);
$t49 = $l3 + 144; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('P', $__astroCompiler_M, $t49)[1];
$t50 = $l3 + 152; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l1 + 296; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
continue 3;
} while (false);
$t55 = C3974::f3974($l1, $l5, 1);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, 2, $t55);
$t56 = $l1 + 296; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ord($__astroCompiler_M[$t56]);
if ($t57) { continue 2; }
$t58 = C3948::f3948($l4);
$t59 = $l3 + 144; $t60 = $t58; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C3760::f3760(($l3 + 144) & 0xFFFFFFFF);
C3982::f3982(($l3 + 144) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 144; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$l8 = unpack('P', $__astroCompiler_M, $t61)[1];
$t62 = $l3 + 152; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l1 + 296; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l1 + 288; $t66 = $l8; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
continue 2;
} while (false);
C3604::f3604($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
do {
$t67 = C3601::f3601($l1, 102);
$t68 = $t67;
if ($t68) { break 1; }
C4047::f4047(($l3 + 96) & 0xFFFFFFFF, $l1);
$t69 = $l3 + 96; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = $l3 + 100; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C1409::f1409(($l3 + 144) & 0xFFFFFFFF, ord($__astroCompiler_M[$t69]), unpack('V', $__astroCompiler_M, $t70)[1]);
C4004::f4004($l1, 132);
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l1 + 548; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = C2775::f2775(unpack('V', $__astroCompiler_M, $t71)[1], $l5, unpack('V', $__astroCompiler_M, $t72)[1], ($l3 + 144) & 0xFFFFFFFF);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, 3, $t73);
break 2;
} while (false);
$t74 = C3973::f3973($l1, $l5);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, 4, $t74);
} while (false);
C3970::f3970(($l3 + 144) & 0xFFFFFFFF, $l1);
$t75 = $l3 + 144; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$l8 = unpack('P', $__astroCompiler_M, $t75)[1];
$t76 = $l3 + 152; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l1 + 296; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l1 + 288; $t80 = $l8; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3511::f3511($l1);
} while (false);
C4004::f4004($l1, 132);
C5931::f5931(($l3 + 72) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
$t81 = $l3 + 76; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l5 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$t83 = $l3 + 72; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l6 = ((unpack('V', $__astroCompiler_M, $t83)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t84 = ($l5 === 0);
if ($t84) { break 1; }
$t85 = $l5; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$t86 = ord($__astroCompiler_M[$t85]);
if ($t86) { break 1; }
$t87 = (($l6 + 4294967292) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l5 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l5 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l6 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l3 + 144; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l5 + 12; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = $l3 + 148; $t93 = ($l6 + (unpack('V', $__astroCompiler_M, $t91)[1])) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t94 = C3971::f3971(($l3 + 144) & 0xFFFFFFFF);
$l6 = $t94;
$l5 = ($l6 + 4294967287) & 0xFFFFFFFF;
$t95 = ($l5 > 23);
if ($t95) { break 2; }
$t96 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t96) { continue 1; }
break;
}
} while (false);
$t97 = ($l6 !== 4294967295);
if ($t97) { break 1; }
C2739::f2739(($l3 + 64) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t98 = $l3 + 108; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ((unpack('V', $__astroCompiler_M, $t98)[1]) !== 1);
if ($t99) { break 1; }
C2739::f2739(($l3 + 56) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t100 = $l3 + 56; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$l5 = ord($__astroCompiler_M[$t100]);
$t101 = ($l5 === 255);
if ($t101) { break 2; }
$t102 = $l3 + 60; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l7 = unpack('V', $__astroCompiler_M, $t102)[1];
$l6 = 32;
do {
do {
do {
$t103 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { break 2; } elseif ($t103 === 1) { break 1; } else { break 3; }
} while (false);
$l6 = 33;
} while (false);
$t104 = $l0; $t105 = $l6; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
$t106 = $l0 + 4; $t107 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
break 4;
} while (false);
C3555::f3555(($l3 + 104) & 0xFFFFFFFF, $l5, $l7);
} while (false);
C5931::f5931(($l3 + 48) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t108 = $l3 + 52; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l6 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l3 + 48; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l5 = unpack('V', $__astroCompiler_M, $t109)[1];
C5931::f5931(($l3 + 40) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
do {
do {
$t110 = ($l6 === 0);
if ($t110) { break 1; }
$t111 = ($l5 === 0);
if ($t111) { break 1; }
$t112 = $l3 + 44; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l6 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = ($l6 === 0);
if ($t113) { break 1; }
$t114 = $l3 + 40; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l7 = ((((unpack('V', $__astroCompiler_M, $t114)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t115 = $l7;
if ($t115) { break 2; }
} while (false);
C7109::f7109(($l3 + 16) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
$t116 = $l3 + 20; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l5 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = $l3 + 16; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l6 = unpack('V', $__astroCompiler_M, $t117)[1];
break 2;
} while (false);
C6306::f6306(($l3 + 32) & 0xFFFFFFFF, $l5);
$t118 = $l3 + 32; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l6 = unpack('V', $__astroCompiler_M, $t118)[1];
C6306::f6306(($l3 + 24) & 0xFFFFFFFF, $l7);
$t119 = $l3 + 28; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l5 = unpack('V', $__astroCompiler_M, $t119)[1];
} while (false);
C7109::f7109(($l3 + 8) & 0xFFFFFFFF, $l6);
$t120 = $l3 + 128; $t121 = 4294967295; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 8; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l3 + 120; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
C7109::f7109($l3, $l5);
$t125 = $l3 + 140; $t126 = 4294967295; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l3 + 132; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l1 + 544; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l1 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l3 + 112; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l3 + 152; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
$t134 = $l3 + 104; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l3 + 144; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = C4532::f4532($l1, $l6, $l5, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF);
$l1 = $t137;
$t138 = $l0; $t139 = 33; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
$t140 = $l0 + 4; $t141 = $l1; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
break 2;
} while (false);
C11809::f11809(1117708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
