<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11760 {
public static function f11760($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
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
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l12 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = ($l12 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l13 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = ($l13 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l14 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = ($l14 === 0);
if ($t5) { break 3; }
$l15 = __add64($l14, $l12);
$t6 = __ltu64($l15, $l14);
if ($t6) { break 4; }
$t7 = __ltu64($l12, $l13);
if ($t7) { break 5; }
$t8 = ($l3 <= 16);
if ($t8) { break 6; }
$t9 = !__ltu64($l15, 2305843009213693952);
if ($t9) { break 7; }
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$l1 = (ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8));
$t11 = $l4 + 64; $t12 = $l1; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255);
$l13 = __sub64($l12, $l13);
$t13 = $l4 + 56; $t14 = $l13; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$l14 = __clz64($l15);
$l16 = $l13 << ($l14 & 63);
$l17 = __shru64($l16, $l14);
$t15 = $l4 + 72; $t16 = $l17; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = ($l17 !== $l13);
if ($t17) { break 8; }
$t18 = $l4 + 64; $t19 = $l1; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l4 + 56; $t21 = $l12; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l17 = $l12 << ($l14 & 63);
$l13 = __shru64($l17, $l14);
$t22 = $l4 + 72; $t23 = $l13; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = ($l13 !== $l12);
if ($t24) { break 9; }
do {
$l5 = ($l1 - (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = __divs32((((__mul32((__s16_32(((4294967200 - $l5) & 0xFFFFFFFF) & 65535)), 80)) + 86960) & 0xFFFFFFFF), 2126);
$t25 = ($l1 > 80);
if ($t25) { break 1; }
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$t26 = $l1 + 1277392; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l12 = unpack('P', $__astroCompiler_M, $t26)[1];
C11867::f11867(($l4 + 32) & 0xFFFFFFFF, $l12, 0, $l15 << ($l14 & 63), 0);
C11867::f11867(($l4 + 16) & 0xFFFFFFFF, $l12, 0, $l16, 0);
C11867::f11867($l4, $l12, 0, $l17, 0);
$t27 = $l1 + 1277400; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$l5 = (0 - (($l5 + ((ord($__astroCompiler_M[$t27]) | (ord($__astroCompiler_M[$t27 + 1]) << 8)))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = $l5;
$l18 = 1 << ($l12 & 63);
$l19 = __add64($l18, -1);
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l20 = (unpack('P', $__astroCompiler_M, $t28)[1]) >> (63 & 63);
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l21 = __shru64((unpack('P', $__astroCompiler_M, $t29)[1]), 63);
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l22 = unpack('P', $__astroCompiler_M, $t30)[1];
$t31 = $l1 + 1277402; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$l6 = (ord($__astroCompiler_M[$t31]) | (ord($__astroCompiler_M[$t31 + 1]) << 8));
$l5 = $l5 & 63;
$t32 = $l4 + 24; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$l23 = unpack('P', $__astroCompiler_M, $t32)[1];
do {
$t33 = $l4 + 40; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$l24 = unpack('P', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 32; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l25 = __shru64((unpack('P', $__astroCompiler_M, $t34)[1]), 63);
$l26 = __add64($l24, $l25);
$l27 = __add64($l26, 1);
$l7 = ((__shru64($l27, $l12)) & 0xFFFFFFFF);
$t35 = ($l7 < 10000);
if ($t35) { break 1; }
$t36 = ($l7 < 1000000);
if ($t36) { break 12; }
do {
$t37 = ($l7 < 100000000);
if ($t37) { break 1; }
$l1 = (int)(($l7 < 1000000000));
$l8 = ($l1) ? 8 : 9;
$l1 = ($l1) ? 100000000 : 1000000000;
break 14;
} while (false);
$l1 = (int)(($l7 < 10000000));
$l8 = ($l1) ? 6 : 7;
$l1 = ($l1) ? 1000000 : 10000000;
break 13;
} while (false);
do {
$t38 = ($l7 < 100);
if ($t38) { break 1; }
$l1 = (int)(($l7 < 1000));
$l8 = ($l1) ? 2 : 3;
$l1 = ($l1) ? 100 : 1000;
break 13;
} while (false);
$l8 = (int)(($l7 > 9));
$l1 = ($l8) ? 10 : 1;
break 12;
} while (false);
C11779::f11779($l1, 81, 1278800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278688, 28, 1278864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278880, 29, 1278912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278928, 28, 1278956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279172, 54, 1279228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1279100, 55, 1279156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257730, 45, 1278972);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1278988, 45, 1279036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11752::f11752(0, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 0, $l1, 1257888);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11752::f11752(0, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 0, $l1, 1257888);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = (int)(($l7 < 100000));
$l8 = ($l1) ? 4 : 5;
$l1 = ($l1) ? 10000 : 100000;
} while (false);
$l12 = $l27 & $l19;
$l28 = __add64($l21, $l22);
$l14 = $l5;
$l9 = __remu($l7, $l1);
$l10 = ((($l8 - $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l17 = __add64((__add64((__sub64($l20, $l23)), $l27)), 1);
$l13 = $l17 & $l19;
$l5 = 0;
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
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l2 + $l5) & 0xFFFFFFFF;
$l6 = ((__divu($l7, $l1)) + 48) & 0xFFFFFFFF;
$t39 = $l11; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$l7 = $l9;
$l16 = $l7 << ($l14 & 63);
$l15 = __add64($l16, $l12);
$t41 = __ltu64($l15, $l17);
if ($t41) { break 3; }
do {
$t42 = ($l8 !== $l5);
if ($t42) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$t43 = ($l1 >= $l3);
if ($t43) { break 6; }
$l17 = 1;
break 3;
} while (false);
do {
$t44 = ($l1 < 10);
if ($t44) { break 1; }
$l1 = __divu($l1, 10);
$l9 = __remu($l7, $l1);
$l7 = $l7;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t45 = ($l3 === $l5);
if ($t45) { break 5; }
continue 2;
} while (false);
break;
}
C11819::f11819(1279052);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l2 + $l1) & 0xFFFFFFFF;
$l12 = __mul64($l12, 10);
$l5 = ((((__shru64($l12, $l14)) & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF;
$t46 = $l7; $t47 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$l15 = __mul64($l17, 10);
$l16 = __mul64($l13, 10);
$l12 = $l12 & $l19;
$t48 = __ltu64($l12, $l16);
if ($t48) { break 2; }
$l13 = $l16;
$l17 = $l15;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t49 = ($l1 >= $l3);
if ($t49) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = __sub64($l16, $l12);
$l3 = (int)(__ltu64($l21, $l18));
$l14 = __mul64($l15, (__sub64($l27, $l28)));
$l20 = __add64($l14, $l15);
$l19 = __sub64($l14, $l15);
$t50 = !__ltu64($l12, $l19);
if ($t50) { break 6; }
$t51 = __ltu64($l21, $l18);
if ($t51) { break 6; }
$l28 = __sub64($l18, $l19);
$l14 = __sub64(0, $l12);
$l27 = __sub64((__mul64($l13, 10)), $l18);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l15 = __add64($l12, $l18);
$t52 = __ltu64($l15, $l19);
if ($t52) { break 1; }
$t53 = !__ltu64((__add64($l19, $l14)), (__add64($l28, $l12)));
if ($t53) { break 1; }
$l3 = 0;
break 8;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t54 = $l7; $t55 = $l5; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$l13 = __add64($l27, $l14);
$l3 = (int)(__ltu64($l13, $l18));
$t56 = !__ltu64($l15, $l19);
if ($t56) { break 8; }
$l14 = __sub64($l14, $l18);
$l12 = $l15;
$t57 = __ltu64($l13, $l18);
if ($t57) { break 8; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = __sub64($l17, $l15);
$l14 = $l1 << ($l14 & 63);
$l1 = (int)(__ltu64($l19, $l14));
$l13 = __sub64($l27, $l28);
$l29 = __add64($l13, 1);
$l18 = __add64($l13, -1);
$t58 = !__ltu64($l15, $l18);
if ($t58) { break 3; }
$t59 = __ltu64($l19, $l14);
if ($t59) { break 3; }
$l28 = __sub64((__sub64($l26, $l28)), (__add64($l16, $l12)));
$l12 = __add64($l12, $l14);
$l27 = __add64((__sub64((__sub64((__add64($l26, $l20)), $l23)), (__add64($l12, $l16)))), 2);
$l16 = __add64((__sub64((__sub64((__add64((__add64($l12, $l21)), $l22)), $l25)), $l24)), $l16);
$l12 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l13 = __add64($l15, $l14);
$t60 = __ltu64($l13, $l18);
if ($t60) { break 1; }
$t61 = !__ltu64((__add64($l28, $l12)), $l16);
if ($t61) { break 1; }
$l1 = 0;
break 5;
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t62 = $l11; $t63 = $l6; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$l19 = __add64($l27, $l12);
$l1 = (int)(__ltu64($l19, $l14));
$t64 = !__ltu64($l13, $l18);
if ($t64) { break 5; }
$l16 = __add64($l16, $l14);
$l12 = __sub64($l12, $l14);
$l15 = $l13;
$t65 = __ltu64($l19, $l14);
if ($t65) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l3, $l3, 1279068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l3, 1279084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l15;
} while (false);
do {
$t66 = !__ltu64($l13, $l29);
if ($t66) { break 1; }
$t67 = $l1;
if ($t67) { break 1; }
do {
$l12 = __add64($l13, $l14);
$t68 = __ltu64($l12, $l29);
if ($t68) { break 1; }
$t69 = __ltu64((__sub64($l29, $l13)), (__sub64($l12, $l29)));
if ($t69) { break 2; }
} while (false);
$t70 = $l0; $t71 = 0; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 5;
} while (false);
do {
do {
$t72 = __ltu64($l13, 2);
if ($t72) { break 1; }
$t73 = !__ltu64((__add64($l17, -4)), $l13);
if ($t73) { break 2; }
} while (false);
$t74 = $l0; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
break 5;
} while (false);
$t76 = $l0 + 8; $t77 = $l10; if ($t76 < 0 || $t76 + 2 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255);
$t78 = $l0 + 4; $t79 = ($l5 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 3;
} while (false);
$l15 = $l12;
} while (false);
do {
$t80 = !__ltu64($l15, $l20);
if ($t80) { break 1; }
$t81 = $l3;
if ($t81) { break 1; }
do {
$l12 = __add64($l15, $l18);
$t82 = __ltu64($l12, $l20);
if ($t82) { break 1; }
$t83 = __ltu64((__sub64($l20, $l15)), (__sub64($l12, $l20)));
if ($t83) { break 2; }
} while (false);
$t84 = $l0; $t85 = 0; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t86 = __ltu64($l15, (__mul64($l17, 20)));
if ($t86) { break 1; }
$t87 = !__ltu64((__add64($l16, (__mul64($l17, -40)))), $l15);
if ($t87) { break 2; }
} while (false);
$t88 = $l0; $t89 = 0; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
break 3;
} while (false);
$t90 = $l0 + 8; $t91 = $l10; if ($t90 < 0 || $t90 + 2 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255);
$t92 = $l0 + 4; $t93 = ($l1 + 1) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
} while (false);
$t94 = $l0; $t95 = $l2; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
