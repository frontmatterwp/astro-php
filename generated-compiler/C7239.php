<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7239 {
public static function f7239($l0, $l1, $l2, $l3, $l4) {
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
$t0 = C7238::f7238($l1);
$t1 = ($l2 > $t0);
if ($t1) { break 1; }
$t2 = $l5 + 16; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = C7238::f7238($l1);
$t5 = ($l2 > $t4);
if ($t5) { break 2; }
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C7290::f7290(($l5 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF, $l2);
$t7 = $l5 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = ($l2 - (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF;
$t8 = $l5 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$l8 = (($l6 < $l7)) ? $l6 : $l7;
$t9 = $l5 + 56; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l24 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l5 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = (int)(($l8 === 0));
do {
do {
$t11 = ($l6 >= $l7);
if ($t11) { break 1; }
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = (($l9 + $l8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroCompiler_M[$t13])))) <= __s32(4294967231));
if ($t14) { break 2; }
$l10 = 0;
} while (false);
do {
$t15 = ($l8 > $l7);
if ($t15) { break 1; }
$l11 = 0;
$l12 = $l8;
$l13 = $l9;
$l6 = ((0 - $l9) & 0xFFFFFFFF) & 3;
$l14 = (($l6 < $l8)) ? $l6 : $l8;
$t16 = ($l14 === 0);
if ($t16) { break 6; }
$l11 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t17 = ($l6 >= $l14);
if ($t17) { break 1; }
$t18 = ($l11 >= $l8);
if ($t18) { break 1; }
do {
do {
do {
$l13 = ($l9 + $l6) & 0xFFFFFFFF;
$t19 = $l13; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l12 = ord($__astroCompiler_M[$t19]);
$t20 = (((($l12 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t20) { break 1; }
$t21 = ($l12 === 194);
if ($t21) { break 2; }
$t22 = ($l12 !== 226);
if ($t22) { break 6; }
$t23 = ((($l6 + 2) & 0xFFFFFFFF) >= $l8);
if ($t23) { break 6; }
$t24 = (($l13 + 1) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 128);
if ($t25) { break 6; }
$t26 = (($l13 + 2) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l11 = ($l11 + ((int)((((ord($__astroCompiler_M[$t26])) & 254) === 168)))) & 0xFFFFFFFF;
break 6;
} while (false);
$l15 = ($l11 + 1) & 0xFFFFFFFF;
$t27 = ($l12 === 13);
if ($t27) { break 2; }
break 4;
} while (false);
$t28 = ((($l6 + 1) & 0xFFFFFFFF) >= $l8);
if ($t28) { break 4; }
$t29 = (($l13 + 1) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l11 = ($l11 + ((int)(((ord($__astroCompiler_M[$t29])) === 133)))) & 0xFFFFFFFF;
break 4;
} while (false);
$t30 = ((($l6 + 1) & 0xFFFFFFFF) >= $l8);
if ($t30) { break 2; }
$t31 = (($l13 + 1) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l11 = (((ord($__astroCompiler_M[$t31])) === 10)) ? $l11 : $l15;
break 3;
} while (false);
C799::f799(($l5 + 8) & 0xFFFFFFFF, $l6, $l9, $l8, 1195752);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l12 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l5 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l13 = unpack('V', $__astroCompiler_M, $t33)[1];
break 9;
} while (false);
$l11 = $l15;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l8, $l7, 1195908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = C7238::f7238($l1);
$t35 = $l5 + 32; $t36 = $t34; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 28; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 24; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C11813::f11813(1195864, 43, ($l5 + 24) & 0xFFFFFFFF, 1195848, 1195784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = C7238::f7238($l1);
$t42 = $l5 + 20; $t43 = $t41; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l5 + 36; $t45 = 13; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 28; $t47 = 13; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l5 + 32; $t49 = ($l5 + 20) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 24; $t51 = ($l5 + 16) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C11769::f11769(1049690, ($l5 + 24) & 0xFFFFFFFF, 1195816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
$l17 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t52 = ($l12 < 4);
if ($t52) { break 1; }
$t53 = $l13; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l6 = unpack('V', $__astroCompiler_M, $t53)[1];
$l15 = $l6 & 2139062143;
$l18 = $l6 ^ 4294967295;
$l19 = (((($l15 + 1987475062) & 0xFFFFFFFF) & ((2374864269 - $l15) & 0xFFFFFFFF)) & $l18) >> (7 & 31);
$l14 = $l6 ^ 3806520034;
$l20 = ((((($l14 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l14) >> (7 & 31)) & 16843009;
$l21 = $l6 >> (24 & 31);
$l22 = (($l15 ^ 218959117) + 2139062143) & 0xFFFFFFFF;
$l14 = 0;
do {
$l23 = $l6 ^ 3267543746;
$l23 = ((($l23 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l23;
$t54 = (($l23 & 2155905152) === 2155905152);
if ($t54) { break 1; }
$l14 = $l6 ^ 2240120197;
$l14 = ((((((($l14 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l14) ^ 4294967295) >> (15 & 31)) & (($l23 ^ 4294967295) >> (7 & 31))) & 65793;
$t55 = ($l12 === 4);
if ($t55) { break 1; }
$t56 = ($l21 !== 194);
if ($t56) { break 1; }
$t57 = $l13 + 4; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$l14 = (((ord($__astroCompiler_M[$t57])) === 133)) ? ($l14 | 16777216) : $l14;
} while (false);
$l22 = $l22 | $l6;
$l19 = $l19 & 16843009;
$t58 = ($l20 === 16843009);
if ($t58) { break 4; }
do {
$l20 = ($l20 ^ 65793) & ((((($l15 + 2139062143) & 0xFFFFFFFF) | $l18) >> (15 & 31)) ^ 65793);
$t59 = ($l20 === 0);
if ($t59) { break 1; }
$l14 = ($l14 + ((((((((($l6 >> (1 & 31)) & 2139062143) ^ 1414812756) + 2139062143) & 0xFFFFFFFF) ^ 4294967295) >> (23 & 31)) & $l20) & 257)) & 0xFFFFFFFF;
} while (false);
$t60 = ($l12 === 4);
if ($t60) { break 4; }
$t61 = (($l6 & 16711680) !== 14811136);
if ($t61) { break 2; }
$t62 = ($l21 !== 128);
if ($t62) { break 2; }
$l20 = 65536;
$l23 = 4;
break 3;
} while (false);
$l14 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t63 = ($l6 >= $l12);
if ($t63) { break 1; }
$t64 = ($l14 >= $l12);
if ($t64) { break 1; }
do {
do {
do {
$l20 = ($l13 + $l6) & 0xFFFFFFFF;
$t65 = $l20; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l15 = ord($__astroCompiler_M[$t65]);
$t66 = (((($l15 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t66) { break 1; }
$t67 = ($l15 === 194);
if ($t67) { break 2; }
$t68 = ($l15 !== 226);
if ($t68) { break 6; }
$t69 = ((($l6 + 2) & 0xFFFFFFFF) >= $l12);
if ($t69) { break 6; }
$t70 = (($l20 + 1) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$t71 = ((ord($__astroCompiler_M[$t70])) !== 128);
if ($t71) { break 6; }
$t72 = $l13 + 2; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l14 = ($l14 + ((int)((((ord($__astroCompiler_M[$t72])) & 254) === 168)))) & 0xFFFFFFFF;
break 6;
} while (false);
$l22 = ($l14 + 1) & 0xFFFFFFFF;
$t73 = ($l15 === 13);
if ($t73) { break 2; }
break 4;
} while (false);
$t74 = ((($l6 + 1) & 0xFFFFFFFF) >= $l12);
if ($t74) { break 4; }
$t75 = (($l20 + 1) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l14 = ($l14 + ((int)(((ord($__astroCompiler_M[$t75])) === 133)))) & 0xFFFFFFFF;
break 4;
} while (false);
$t76 = ((($l6 + 1) & 0xFFFFFFFF) >= $l12);
if ($t76) { break 2; }
$t77 = (($l20 + 1) & 0xFFFFFFFF); if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$l14 = (((ord($__astroCompiler_M[$t77])) === 10)) ? $l14 : $l22;
break 3;
} while (false);
$l6 = ((($l11 + ((__mul32($l16, 16843009)) >> (24 & 31))) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
do {
$t78 = ((int)(($l8 >= $l7))) | $l10;
if ($t78) { break 1; }
$l12 = ($l9 + $l8) & 0xFFFFFFFF;
$t79 = (($l12 + 4294967295) & 0xFFFFFFFF); if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$t80 = ((ord($__astroCompiler_M[$t79])) !== 13);
if ($t80) { break 1; }
$t81 = $l12; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$t82 = ((ord($__astroCompiler_M[$t81])) !== 10);
if ($t82) { break 1; }
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l8 = ($l6 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t83 = C7234::f7234($l1, $l8);
$l6 = $t83;
do {
$t84 = ($l2 > $l4);
if ($t84) { break 1; }
$t85 = ($l2 < $l6);
if ($t85) { break 1; }
do {
$t86 = ($l6 === $l4);
if ($t86) { break 1; }
do {
$t87 = ($l6 === 0);
if ($t87) { break 1; }
$t88 = (($l3 + $l6) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$t89 = (__s32((__s8_32(ord($__astroCompiler_M[$t88])))) <= __s32(4294967231));
if ($t89) { break 3; }
} while (false);
$t90 = ($l2 === $l4);
if ($t90) { break 1; }
$t91 = (($l3 + $l2) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$t92 = (__s32((__s8_32(ord($__astroCompiler_M[$t91])))) <= __s32(4294967231));
if ($t92) { break 2; }
} while (false);
$l13 = 0;
do {
$t93 = ($l2 === $l6);
if ($t93) { break 1; }
$l14 = ($l2 - $l6) & 0xFFFFFFFF;
$l6 = ($l3 + $l6) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = 1;
do {
$t94 = $l6; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$l15 = __s8_32(ord($__astroCompiler_M[$t94]));
$t95 = (__s32($l15) > __s32(4294967295));
if ($t95) { break 1; }
$l12 = 0;
$t96 = ($l15 < 4294967232);
if ($t96) { break 1; }
$l12 = (($l15 < 4294967280)) ? 1 : 2;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l13 = ($l12 + $l13) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
$t97 = $l14;
if ($t97) { continue 1; }
break;
}
} while (false);
$t98 = $l0 + 4; $t99 = $l13; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0; $t101 = $l8; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
return;
} while (false);
C11805::f11805($l3, $l4, $l6, $l2, 1195924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l22;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = ($l12 < 6);
if ($t102) { break 2; }
$t103 = ($l21 !== 226);
if ($t103) { break 2; }
$t104 = $l13 + 4; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$t105 = ((ord($__astroCompiler_M[$t104])) !== 128);
if ($t105) { break 2; }
$l20 = 16777216;
$l23 = 5;
} while (false);
$t106 = (($l13 + $l23) & 0xFFFFFFFF); if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l14 = ((((((ord($__astroCompiler_M[$t106])) & 254) === 168)) ? $l20 : 0) + $l14) & 0xFFFFFFFF;
} while (false);
$l14 = ($l14 + $l19) & 0xFFFFFFFF;
do {
$t107 = (($l22 & 2155905152) === 2155905152);
if ($t107) { break 1; }
$l14 = ($l14 - (((((((($l15 ^ 168430090) + 2139062143) & 0xFFFFFFFF) | $l6) ^ 4294967295) >> (15 & 31)) & (($l22 >> (7 & 31)) ^ 4294967295)) & 65793)) & 0xFFFFFFFF;
$t108 = ($l12 === 4);
if ($t108) { break 1; }
$t109 = ($l21 !== 13);
if ($t109) { break 1; }
$t110 = $l13 + 4; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$l14 = (((ord($__astroCompiler_M[$t110])) === 10)) ? (($l14 + 4278190080) & 0xFFFFFFFF) : $l14;
} while (false);
C799::f799($l5, 4, $l13, $l12, 1195768);
$l6 = ($l17 + 1) & 0xFFFFFFFF;
$t111 = $l6;
$l6 = (int)(($l6 === 63));
$l17 = ($l6) ? 0 : $t111;
$l12 = ($l14 + $l16) & 0xFFFFFFFF;
$l16 = ($l6) ? 0 : $l12;
$l11 = ((($l6) ? ((__mul32($l12, 16843009)) >> (24 & 31)) : 0) + $l11) & 0xFFFFFFFF;
$t112 = $l5 + 4; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l12 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l5; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l13 = unpack('V', $__astroCompiler_M, $t113)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
