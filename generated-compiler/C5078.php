<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5078 {
public static function f5078($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = $l8 >> (3 & 31);
$l9 = (($l7 < 8)) ? $l7 : (__mul32($l2, 7));
$t7 = ($l3 <= ($l9 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l9 + 1) & 0xFFFFFFFF;
C5079::f5079(($l5 + 48) & 0xFFFFFFFF, $l7, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l11 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l5 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l4 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l10; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l11; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l16 = ((unpack('P', $__astroCompiler_M, $t26)[1]) ^ -1) & -9187201950435737472;
$l12 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t27 = ($l6 === 0);
if ($t27) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t28 = ($l16 !== 0);
if ($t28) { break 2; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t29 = $l2; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l16 = ((unpack('P', $__astroCompiler_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF;
$t30 = C5080::f5080(($l5 + 16) & 0xFFFFFFFF, $l1, $l13);
$l17 = $t30;
$t31 = C5081::f5081($l12, $l17);
$l7 = $t31;
$l8 = ((__shru64($l17, 25)) & 0xFFFFFFFF);
$t32 = (($l4 + $l7) & 0xFFFFFFFF); $t33 = $l8; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = (((($l4 + ((($l7 + 4294967288) & 0xFFFFFFFF) & $l11)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$l7 = ((($l4 + (__mul32($l7, 4294967284))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l13 = ((((unpack('V', $__astroCompiler_M, $t36)[1]) + (__mul32($l13, 4294967284))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t37 = $l13 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l13; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l16 = (__add64($l16, -1)) & $l16;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l3 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l10 - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C5082::f5082($l1, $l12);
C5083::f5083(($l5 + 20) & 0xFFFFFFFF);
break 3;
} while (false);
$l2 = ($l2 + ((int)((($l8 & 7) !== 0)))) & 0xFFFFFFFF;
$t48 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l4 = unpack('V', $__astroCompiler_M, $t48)[1];
$l3 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t49 = $l2;
if ($t49) { break 1; }
do {
do {
$t50 = ($l8 < 8);
if ($t50) { break 1; }
$t51 = $l4; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = (($l4 + $l8) & 0xFFFFFFFF); $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
break 2;
} while (false);
$t54 = ($l8 === 0);
if ($t54) { break 1; }
__copy($__astroCompiler_M, ($l4 + 8) & 0xFFFFFFFF, $l4, $l8);
} while (false);
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$l3 = $l2;
$t55 = ($l3 === $l8);
if ($t55) { break 1; }
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$l13 = ($l4 + $l3) & 0xFFFFFFFF;
$t56 = $l13; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ((ord($__astroCompiler_M[$t56])) !== 128);
if ($t57) { continue 3; }
$l10 = ($l4 + (__mul32($l2, 4294967284))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t58 = C5080::f5080(($l5 + 16) & 0xFFFFFFFF, $l1, $l3);
$l16 = $t58;
$l11 = $l7 & (($l16 & 0xFFFFFFFF));
$t59 = C5081::f5081($l1, $l16);
$l12 = $t59;
$t60 = ((((($l3 - $l11) & 0xFFFFFFFF) ^ (($l12 - $l11) & 0xFFFFFFFF)) & $l7) < 8);
if ($t60) { break 3; }
$l11 = ($l4 + $l12) & 0xFFFFFFFF;
$t61 = $l11; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$l14 = ord($__astroCompiler_M[$t61]);
$l15 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t62 = $l11; $t63 = $l15; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = (((($l4 + ((($l12 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t65 = $l15; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$l11 = ((($l4 + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
do {
$t66 = ($l14 !== 255);
if ($t66) { break 1; }
$t67 = $l13; $t68 = 255; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = (((($l4 + ((($l3 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t70 = 255; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l10 + 8; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l11 + 8; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l10; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l11; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
continue 5;
} while (false);
C3381::f3381($l10, $l11, 3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l1 + 8; $t78 = ($l9 - $l6) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 6;
} while (false);
$l11 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t79 = $l13; $t80 = $l11; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = (((($l4 + ((($l3 + 4294967288) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t82 = $l11; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = $l3; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$l16 = unpack('P', $__astroCompiler_M, $t83)[1];
$t84 = $l3; $t85 = __add64(((__shru64(($l16 ^ -1), 7)) & 72340172838076673), ($l16 | 9187201950435737471)); if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11640::f11640($l5, $l4);
$t86 = $l5 + 4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l10 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = $l5; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l11 = unpack('V', $__astroCompiler_M, $t87)[1];
break 2;
} while (false);
$l11 = 4294967295;
} while (false);
$t88 = $l0 + 4; $t89 = $l10; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
