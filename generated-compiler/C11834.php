<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11834 {
public static function f11834($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 8);
if ($t0) { break 1; }
$l2 = $l1 & 7;
$t1 = ($l2 === 0);
if ($t1) { break 6; }
$t2 = $l0 + 160; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l3 > 40);
if ($t3) { break 2; }
do {
$t4 = $l3;
if ($t4) { break 1; }
$t5 = $l0 + 160; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 7;
} while (false);
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l5 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l7 = $l6 & 3;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1279548; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) >> ($l2 & 31));
$l9 = 0;
$l2 = $l0;
do {
do {
$t8 = ($l5 < 12);
if ($t8) { break 1; }
$l5 = $l6 & 2147483644;
$l9 = 0;
$l2 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t9)[1]), $l8)), $l9);
$t10 = $l2; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l2 + 4) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t12)[1]), $l8)), (__shru64($l9, 32)));
$t13 = $l6; $t14 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t15 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t15)[1]), $l8)), (__shru64($l9, 32)));
$t16 = $l6; $t17 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l6 = ($l2 + 12) & 0xFFFFFFFF;
$t18 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t18)[1]), $l8)), (__shru64($l9, 32)));
$t19 = $l6; $t20 = $l9; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l9 = __shru64($l9, 32);
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t21 = $l5;
if ($t21) { continue 1; }
break;
}
$t22 = ($l7 === 0);
if ($t22) { break 2; }
} while (false);
$l5 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t23)[1]), $l8)), $l9);
$t24 = $l2; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l9 = __shru64($l9, 32);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t26 = $l5;
if ($t26) { continue 1; }
break;
}
} while (false);
do {
$t27 = ($l9 === 0);
if ($t27) { break 1; }
$t28 = ($l3 === 40);
if ($t28) { break 4; }
$t29 = (($l0 + $l4) & 0xFFFFFFFF); $t30 = ($l9 & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t31 = $l0 + 160; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 6;
} while (false);
$t33 = $l0 + 160; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l6 > 40);
if ($t34) { break 3; }
do {
$t35 = $l6;
if ($t35) { break 1; }
$t36 = $l0 + 160; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
$t38 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1279548; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l1 = (($l5 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l3 = $l1 & 3;
$l9 = 0;
$l2 = $l0;
do {
do {
$t39 = ($l5 < 12);
if ($t39) { break 1; }
$l5 = $l1 & 2147483644;
$l9 = 0;
$l2 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t40)[1]), $l8)), $l9);
$t41 = $l2; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l1 = ($l2 + 4) & 0xFFFFFFFF;
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t43)[1]), $l8)), (__shru64($l9, 32)));
$t44 = $l1; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l1 = ($l2 + 8) & 0xFFFFFFFF;
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t46)[1]), $l8)), (__shru64($l9, 32)));
$t47 = $l1; $t48 = $l9; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l1 = ($l2 + 12) & 0xFFFFFFFF;
$t49 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t49)[1]), $l8)), (__shru64($l9, 32)));
$t50 = $l1; $t51 = $l9; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l9 = __shru64($l9, 32);
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t52 = $l5;
if ($t52) { continue 1; }
break;
}
$t53 = ($l3 === 0);
if ($t53) { break 2; }
} while (false);
$l5 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t54 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l9 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t54)[1]), $l8)), $l9);
$t55 = $l2; $t56 = $l9; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l9 = __shru64($l9, 32);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t57 = $l5;
if ($t57) { continue 1; }
break;
}
} while (false);
do {
$t58 = ($l9 === 0);
if ($t58) { break 1; }
$t59 = ($l6 === 40);
if ($t59) { break 5; }
$t60 = (($l0 + $l7) & 0xFFFFFFFF); $t61 = ($l9 & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
} while (false);
$t62 = $l0 + 160; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
C11770::f11770(0, $l3, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l6, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t64 = (($l1 & 8) === 0);
if ($t64) { break 1; }
$t65 = $l0 + 160; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l3 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l3 > 40);
if ($t66) { break 2; }
do {
do {
$t67 = $l3;
if ($t67) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l6 = (($l5 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l7 = $l6 & 3;
$l8 = 0;
$l2 = $l0;
do {
do {
$t68 = ($l5 < 12);
if ($t68) { break 1; }
$l5 = $l6 & 2147483644;
$l8 = 0;
$l2 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t69 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l8 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t69)[1]), 390625)), $l8);
$t70 = $l2; $t71 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l6 = ($l2 + 4) & 0xFFFFFFFF;
$t72 = $l6; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l8 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t72)[1]), 390625)), (__shru64($l8, 32)));
$t73 = $l6; $t74 = $l8; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t75 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l8 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t75)[1]), 390625)), (__shru64($l8, 32)));
$t76 = $l6; $t77 = $l8; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l6 = ($l2 + 12) & 0xFFFFFFFF;
$t78 = $l6; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l8 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t78)[1]), 390625)), (__shru64($l8, 32)));
$t79 = $l6; $t80 = $l8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l8 = __shru64($l8, 32);
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t81 = $l5;
if ($t81) { continue 1; }
break;
}
$t82 = ($l7 === 0);
if ($t82) { break 2; }
} while (false);
$l5 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t83 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l8 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t83)[1]), 390625)), $l8);
$t84 = $l2; $t85 = $l8; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l8 = __shru64($l8, 32);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t86 = $l5;
if ($t86) { continue 1; }
break;
}
} while (false);
$t87 = ($l8 === 0);
if ($t87) { break 1; }
$t88 = ($l3 === 40);
if ($t88) { break 4; }
$t89 = (($l0 + $l4) & 0xFFFFFFFF); $t90 = ($l8 & 0xFFFFFFFF); if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t91 = $l0 + 160; $t92 = $l3; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
do {
$t93 = (($l1 & 16) === 0);
if ($t93) { break 1; }
$t94 = C11783::f11783($l0, 1279588, 2);
} while (false);
do {
$t95 = (($l1 & 32) === 0);
if ($t95) { break 1; }
$t96 = C11783::f11783($l0, 1279596, 3);
} while (false);
do {
$t97 = (($l1 & 64) === 0);
if ($t97) { break 1; }
$t98 = C11783::f11783($l0, 1279608, 5);
} while (false);
do {
$t99 = (($l1 & 128) === 0);
if ($t99) { break 1; }
$t100 = C11783::f11783($l0, 1279628, 10);
} while (false);
do {
$t101 = (($l1 & 256) === 0);
if ($t101) { break 1; }
$t102 = C11783::f11783($l0, 1279668, 19);
} while (false);
$t103 = C11784::f11784($l0, $l1);
$s0 = $l0;
return $s0;
} while (false);
C11770::f11770(0, $l3, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(40, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
