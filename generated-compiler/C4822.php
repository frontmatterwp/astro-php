<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4822 {
public static function f4822($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === $l3);
if ($t3) { break 2; }
} while (false);
do {
do {
do {
do {
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t4 = $l0 + 156; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = C661::f661($l7, $l8, 1140188);
$t6 = $t5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ($l3 >= (unpack('V', $__astroCompiler_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l6 + 28; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = C661::f661($l7, $l8, 1140292);
$l9 = $t10;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) > $l3);
if ($t12) { continue 1; }
break;
}
$l10 = ($l8 + 1) & 0xFFFFFFFF;
$t13 = C661::f661($l7, $l10, 1140308);
$t14 = $t13; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) >= $l3);
if ($t15) { break 2; }
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C4688::f4688(unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1], ($l6 + 28) & 0xFFFFFFFF);
$l8 = $t18;
$l10 = ($l8 - ((int)(($l8 !== 0)))) & 0xFFFFFFFF;
break 2;
} while (false);
$t19 = $l6 + 28; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
do {
do {
$l11 = ($l8 + 17) & 0xFFFFFFFF;
$t21 = $l0 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l12 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l11 > $l12);
if ($t22) { break 1; }
$t23 = ($l11 < $l9);
if ($t23) { break 4; }
$l10 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l13 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l9 === 128);
if ($t25) { break 3; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l12 = ($l13 + $l9) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t26 = $l12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) <= $l3);
if ($t27) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4823::f4823(($l6 + 8) & 0xFFFFFFFF, $l7, $l9, 1140392);
$l10 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t28 = $l6 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = ((unpack('V', $__astroCompiler_M, $t28)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t29 = $l6 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l8 === 0);
if ($t30) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
$t31 = $l9; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l13 = unpack('V', $__astroCompiler_M, $t31)[1];
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t32 = ($l13 <= $l3);
if ($t32) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = ($l12 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
C4823::f4823(($l6 + 16) & 0xFFFFFFFF, $l7, $l11, 1140276);
$t33 = $l6 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l6 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C4688::f4688(unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], ($l6 + 28) & 0xFFFFFFFF);
$l10 = ((($l8 + $t35) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
} while (false);
$t36 = $l0 + 156; $t37 = $l10; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = C661::f661($l7, $l10, 1140324);
$l8 = $t38;
$t39 = $l8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l14 = ($l3 - (unpack('V', $__astroCompiler_M, $t39)[1])) & 0xFFFFFFFF;
do {
do {
do {
$t40 = $l8 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l8 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l8 === 0);
if ($t41) { break 1; }
$t42 = $l0 + 28; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('V', $__astroCompiler_M, $t42)[1];
$l8 = $l8 ^ 4294967295;
$t43 = ($l9 <= $l8);
if ($t43) { break 3; }
$t44 = $l0 + 24; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l8 = ((unpack('V', $__astroCompiler_M, $t44)[1]) + (__mul32($l8, 12))) & 0xFFFFFFFF;
$t45 = $l8 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l9 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l14 < $l9);
if ($t46) { break 1; }
$l9 = ($l14 - $l9) & 0xFFFFFFFF;
$t47 = $l8 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l7 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = ($l9 >= $l7);
if ($t48) { break 2; }
$t49 = $l8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = (((unpack('V', $__astroCompiler_M, $t49)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l14 = unpack('V', $__astroCompiler_M, $t50)[1];
} while (false);
$t51 = $l0 + 148; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l13 = unpack('V', $__astroCompiler_M, $t51)[1];
$l11 = 1;
$t52 = $l0 + 144; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l8 = unpack('V', $__astroCompiler_M, $t52)[1];
$l15 = $l8;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t53 = ($l8 > 4294967263);
if ($t53) { break 5; }
$l7 = ($l8 + 32) & 0xFFFFFFFF;
$t54 = ($l7 >= $l2);
if ($t54) { break 5; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t55 = ($l8 >= $l7);
if ($t55) { continue 2; }
do {
do {
do {
$l12 = ($l1 + $l8) & 0xFFFFFFFF;
$t56 = $l12; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l9 = ord($__astroCompiler_M[$t56]);
$t57 = ($l9 + 4294967286) & 0xFFFFFFFF;
if ($t57 === 0) { break 3; } elseif ($t57 === 1) { break 2; } elseif ($t57 === 2) { break 2; } elseif ($t57 === 3) { break 1; } else { break 2; }
} while (false);
$t58 = $l6 + 28; $t59 = ($l12 + 1) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = C4824::f4824(($l6 + 28) & 0xFFFFFFFF, 1140224);
$l8 = ($t60) ? (($l8 + 1) & 0xFFFFFFFF) : $l8;
break 2;
} while (false);
do {
do {
$l9 = __s8_32($l9 & 255);
$t61 = (__s32($l9) > __s32(4294967295));
if ($t61) { break 1; }
$t62 = ($l9 !== 4294967266);
if ($t62) { break 2; }
$t63 = $l6 + 44; $t64 = 2; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$t65 = $l6 + 40; $t66 = (((($l8 + 3) & 0xFFFFFFFF) > $l2)) ? 0 : (($l9 + $l1) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l6 + 32; $t68 = 2; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l6 + 28; $t70 = 1140356; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
do {
do {
$t71 = C4825::f4825(($l6 + 40) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$t73 = $l6 + 32; $t74 = 2; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l6 + 28; $t76 = 1140358; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = C4825::f4825(($l6 + 40) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF);
$t78 = $t77;
if ($t78) { break 2; }
} while (false);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
break 4;
} while (false);
$l11 = 0;
$l8 = $l9;
continue 4;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 3;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l11 = 0;
continue 2;
} while (false);
$t79 = $l0 + 152; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l11 = 1;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t81 = $l0 + 148; $t82 = $l13; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l15 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l9, $l7, 1140340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l8, $l9, 1142076);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l9, $l11, $l12, 1140260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t83 = ($l8 < $l2);
if ($t83) { break 1; }
do {
do {
$t84 = $l11 & 1;
if ($t84) { break 1; }
C799::f799($l6, $l15, $l1, $l2, 1140360);
$t85 = $l6; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l6 + 4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
C11771::f11771(($l6 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t85)[1], unpack('V', $__astroCompiler_M, $t86)[1]);
$t87 = $l6 + 28; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = ((unpack('V', $__astroCompiler_M, $t87)[1]) === 1);
if ($t88) { break 4; }
do {
$t89 = $l6 + 36; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l12 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l12;
if ($t90) { break 1; }
$l7 = 0;
break 3;
} while (false);
$t91 = $l6 + 32; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l8 = unpack('V', $__astroCompiler_M, $t91)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = 1;
do {
$t92 = $l8; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$l1 = __s8_32(ord($__astroCompiler_M[$t92]));
$t93 = (__s32($l1) > __s32(4294967295));
if ($t93) { break 1; }
$l9 = 0;
$t94 = ($l1 < 4294967232);
if ($t94) { break 1; }
$l9 = (($l1 < 4294967280)) ? 1 : 2;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t95 = $l12;
if ($t95) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l2 - $l15) & 0xFFFFFFFF;
} while (false);
$t96 = $l0 + 144; $t97 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 152; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l8 = ((unpack('V', $__astroCompiler_M, $t98)[1]) + $l7) & 0xFFFFFFFF;
$t99 = $l0 + 152; $t100 = $l8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l9 = ($l0 + 32) & 0xFFFFFFFF;
do {
do {
$t101 = $l4;
if ($t101) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t102 = C5121::f5121($l9, $l4, $l5);
$l12 = $t102;
$t103 = $l0 + 152; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l8 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l0 + 148; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l13 = unpack('V', $__astroCompiler_M, $t104)[1];
$l7 = 1;
} while (false);
$t105 = $l0 + 140; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
C5122::f5122($l9, $l13, $l8, $l10, $l14, 1, unpack('V', $__astroCompiler_M, $t105)[1], $l7, $l12);
$t106 = $l0 + 4; $t107 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0; $t109 = 1; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 7;
} while (false);
$t110 = (($l1 + $l8) & 0xFFFFFFFF); if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$l9 = ord($__astroCompiler_M[$t110]);
$t111 = ($l9 + 4294967286) & 0xFFFFFFFF;
if ($t111 === 0) { break 4; } elseif ($t111 === 1) { break 2; } elseif ($t111 === 2) { break 2; } elseif ($t111 === 3) { break 3; } else { break 2; }
} while (false);
$t112 = $l6 + 32; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l6 + 40; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
C11813::f11813(1140112, 43, ($l6 + 40) & 0xFFFFFFFF, 1140156, 1140376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l9 = __s8_32($l9 & 255);
$t115 = (__s32($l9) <= __s32(4294967295));
if ($t115) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 4;
} while (false);
do {
$t116 = ($l9 !== 4294967266);
if ($t116) { break 1; }
$t117 = $l6 + 44; $t118 = 2; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$t119 = $l6 + 40; $t120 = (((($l8 + 3) & 0xFFFFFFFF) > $l2)) ? 0 : (($l9 + $l1) & 0xFFFFFFFF); if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l6 + 32; $t122 = 2; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l6 + 28; $t124 = 1140356; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
do {
do {
$t125 = C4825::f4825(($l6 + 40) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
$t127 = $l6 + 32; $t128 = 2; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l6 + 28; $t130 = 1140358; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = C4825::f4825(($l6 + 40) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF);
$t132 = $t131;
if ($t132) { break 2; }
} while (false);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
break 4;
} while (false);
$l11 = 0;
$l8 = $l9;
continue 4;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l11 = 0;
continue 3;
} while (false);
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$t133 = $l6 + 28; $t134 = (($l9 < $l2)) ? (($l9 + $l1) & 0xFFFFFFFF) : 0; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = C4824::f4824(($l6 + 28) & 0xFFFFFFFF, 1140224);
$l8 = ($t135) ? $l9 : $l8;
} while (false);
$t136 = $l0 + 152; $t137 = 0; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$l11 = 1;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t138 = $l0 + 148; $t139 = $l13; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l15 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
