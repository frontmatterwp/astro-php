<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4280 {
public static function f4280($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3604::f3604($l1);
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t1 = ($l6 === 13);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = ($l6 === 24);
if ($t3) { break 2; }
$t4 = ($l6 === 50);
if ($t4) { break 3; }
$t5 = ($l6 === 72);
if ($t5) { break 4; }
do {
$t6 = ($l6 === 103);
if ($t6) { break 1; }
$t7 = ($l6 === 109);
if ($t7) { break 6; }
$t8 = ($l6 === 143);
if ($t8) { break 7; }
$t9 = ($l6 === 168);
if ($t9) { break 8; }
break 9;
} while (false);
$t10 = $l1 + 552; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 8; }
$l3 = 68;
$t12 = C4281::f4281($l1, $l2);
$l6 = $t12;
break 10;
} while (false);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 104; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 96; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = C4282::f4282($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t19;
$l3 = 66;
break 9;
} while (false);
C3604::f3604($l1);
C4283::f4283(($l4 + 24) & 0xFFFFFFFF, $l1, ($l9 & 0xFFFFFFFF), 0);
$t20 = $l4 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 84; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 24; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l6 = ord($__astroCompiler_M[$t23]);
$t24 = $l4 + 80; $t25 = $l6; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
do {
$t26 = (((($l6 + 4294967264) & 0xFFFFFFFF) & 255) < 9);
if ($t26) { break 1; }
C6306::f6306(($l4 + 16) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t27 = $l4 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l4 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C4284::f4284(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
C3549::f3549(($l4 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l4 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l3 = ord($__astroCompiler_M[$t31]);
break 9;
} while (false);
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 72; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 68; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 60; $t39 = 4; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l4 + 124; $t41 = 2; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = C3676::f3676($l7, $l2, $l5, $l6, $l3, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t42;
$t43 = $l1 + 553; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = (__s32((__s8_32(ord($__astroCompiler_M[$t43])))) >= __s32(0));
if ($t44) { break 7; }
C3963::f3963(($l1 + 360) & 0xFFFFFFFF, $l6);
break 7;
} while (false);
$t45 = $l1 + 552; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t45])) === 0);
if ($t46) { break 5; }
C3985::f3985(($l4 + 96) & 0xFFFFFFFF, $l1);
do {
$t47 = $l4 + 104; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = ((ord($__astroCompiler_M[$t47])) === 62);
if ($t48) { break 1; }
$t49 = $l1 + 288; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('P', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 296; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
break 6;
} while (false);
$l3 = 69;
$t51 = C4285::f4285($l1, $l2);
$l6 = $t51;
break 7;
} while (false);
$t52 = $l1 + 552; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$t53 = ((ord($__astroCompiler_M[$t52])) === 0);
if ($t53) { break 4; }
C3985::f3985(($l4 + 96) & 0xFFFFFFFF, $l1);
$t54 = $l4 + 104; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l6 = ord($__astroCompiler_M[$t54]);
$t55 = ($l6 === 109);
if ($t55) { break 1; }
$t56 = ($l6 === 143);
if ($t56) { break 2; }
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l4 + 104; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l3; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l4 + 96; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = C4286::f4286($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t63;
break 5;
} while (false);
$l3 = 67;
$t64 = C4287::f4287($l1, $l2);
$l6 = $t64;
break 5;
} while (false);
$l3 = 65;
$t65 = C4288::f4288($l1, $l2);
$l6 = $t65;
break 4;
} while (false);
C4055::f4055(($l4 + 44) & 0xFFFFFFFF, $l1);
$l7 = ($l9 & 0xFFFFFFFF);
do {
$t66 = C2729::f2729($l3);
$t67 = $t66;
if ($t67) { break 1; }
$l8 = ($l1 + 320) & 0xFFFFFFFF;
C5931::f5931(($l4 + 32) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t68 = $l4 + 36; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t68)[1]), 20);
$t69 = $l4 + 32; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l6 = unpack('V', $__astroCompiler_M, $t69)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t70 = ($l5 === 0);
if ($t70) { break 2; }
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l6 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = C4289::f4289(unpack('V', $__astroCompiler_M, $t71)[1], unpack('V', $__astroCompiler_M, $t72)[1]);
C3573::f3573($l8, $t73);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = ($l6 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3929::f3929($l3, ($l4 + 44) & 0xFFFFFFFF);
C4136::f4136(($l4 + 60) & 0xFFFFFFFF, $l1, 0, 0);
$t74 = $l3 + 8; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l4 + 104; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l4 + 96; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = C4225::f4225($l1, $l7, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t80;
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l3 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l1 + 544; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l4 + 92; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 88; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 80; $t88 = 4; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l4 + 124; $t90 = 2; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
$t91 = C3676::f3676($l5, $l2, $l3, 34, $l6, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t91;
$t92 = $l1 + 553; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = (__s32((__s8_32(ord($__astroCompiler_M[$t92])))) > __s32(4294967295));
if ($t93) { break 2; }
C3963::f3963(($l1 + 360) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
do {
$t94 = (($l5 & 255) !== 18);
if ($t94) { break 1; }
$t95 = $l4 + 104; $t96 = 14; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l4 + 96; $t98 = $l9; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = C4290::f4290(($l4 + 96) & 0xFFFFFFFF);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t99);
C3604::f3604($l1);
} while (false);
$t100 = $l3 + 8; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l4 + 104; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l3; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
$t104 = $l4 + 96; $t105 = unpack('P', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = C4286::f4286($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t106;
} while (false);
$l3 = 67;
} while (false);
$t107 = $l0; $t108 = $l3; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
$t109 = $l0 + 4; $t110 = $l6; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
