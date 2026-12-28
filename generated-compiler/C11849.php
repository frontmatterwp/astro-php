<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11849 {
public static function f11849($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 & 134217728) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l5 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$t3 = $l5;
if ($t3) { break 2; }
} while (false);
$l5 = 0;
$t4 = $l4 & 268435456;
if ($t4) { break 2; }
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 12; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 8; $t10 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = $l6 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = 1;
$t14 = $l3 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l3 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (__indirect($l9, 'I32,I32,I32->I32'))($l7, $l8, unpack('V', $__astroCompiler_M, $t15)[1]);
$t17 = $t16;
if ($t17) { break 8; }
do {
$t18 = ($l6 === 0);
if ($t18) { break 1; }
$t19 = (__indirect($l9, 'I32,I32,I32->I32'))($l7, 1279792, 3);
$t20 = $t19;
if ($t20) { break 9; }
} while (false);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l8;
if ($t22) { continue 1; }
break;
}
} while (false);
$l10 = 0;
break 6;
} while (false);
$t23 = $l4 & 268435456;
if ($t23) { break 1; }
$t24 = $l3 + 12; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 8; $t27 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l9 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l9;
if ($t29) { break 2; }
$l11 = 0;
break 4;
} while (false);
$t30 = $l2 + 14; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$l12 = (ord($__astroCompiler_M[$t30]) | (ord($__astroCompiler_M[$t30 + 1]) << 8));
$t31 = $l12;
if ($t31) { break 2; }
$l0 = 1;
$l11 = 0;
$l1 = 0;
break 3;
} while (false);
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l13 = unpack('V', $__astroCompiler_M, $t32)[1];
do {
do {
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l6 < 16);
if ($t34) { break 1; }
$t35 = C11791::f11791($l9, $l6);
$l8 = $t35;
break 2;
} while (false);
do {
$t36 = $l6;
if ($t36) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l7 = $l6 & 3;
$l10 = 0;
$l8 = 0;
do {
$t37 = ($l6 < 4);
if ($t37) { break 1; }
$l14 = $l6 & 12;
$l10 = 0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l9 + $l10) & 0xFFFFFFFF;
$t38 = $l6; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = (($l6 + 1) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = (($l6 + 2) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = (($l6 + 3) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l8 = ((((((($l8 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t38])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t39])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t40])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t41])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$t42 = ($l14 !== $l10);
if ($t42) { continue 1; }
break;
}
$t43 = ($l7 === 0);
if ($t43) { break 2; }
} while (false);
$l6 = ($l9 + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t44 = $l6; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l8 = ($l8 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t44])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t45 = $l7;
if ($t45) { continue 1; }
break;
}
} while (false);
$l11 = ((($l11 + ((int)(($l13 !== 0)))) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF;
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l9 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l9 === 0);
if ($t47) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l3 + 12; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 8; $t51 = $l0; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t52 = $l3 + 16; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l6 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l6;
if ($t53) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l9 = $l12;
$l13 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t54 = $l3 + 20; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l15 = unpack('V', $__astroCompiler_M, $t54)[1];
$l14 = ($l6 + $l15) & 0xFFFFFFFF;
$t55 = $l3 + 28; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l16 = unpack('V', $__astroCompiler_M, $t55)[1];
$l7 = 0;
$l10 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l6;
$t56 = ($l8 === $l14);
if ($t56) { break 2; }
do {
do {
$t57 = $l8; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$l6 = __s8_32(ord($__astroCompiler_M[$t57]));
$t58 = (__s32($l6) <= __s32(4294967295));
if ($t58) { break 1; }
$l6 = ($l8 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t59 = ($l6 >= 4294967264);
if ($t59) { break 1; }
$l6 = ($l8 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l8 + ((($l6 > 4294967279)) ? 4 : 3)) & 0xFFFFFFFF;
} while (false);
$l10 = ((($l6 - $l8) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t60 = ($l9 !== $l7);
if ($t60) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = ($l9 === $l7);
if ($t61) { break 1; }
$l13 = ($l15 + $l13) & 0xFFFFFFFF;
do {
do {
$t62 = $l16;
if ($t62) { break 1; }
$l9 = ($l9 - $l7) & 0xFFFFFFFF;
$l11 = ($l11 + $l7) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = ($l16 + $l13) & 0xFFFFFFFF;
do {
$t63 = ((($l9 + 4294967295) & 0xFFFFFFFF) === $l7);
if ($t63) { break 1; }
$l11 = ((($l11 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l9 = (($l7 ^ 4294967295) + $l9) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t64 = ($l13 > $l1);
if ($t64) { break 1; }
$l11 = $l12;
$l1 = $l13;
break 5;
} while (false);
C11770::f11770(0, $l13, $l1, 1280064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t65 = $l3 + 16; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l6 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l6 === 0);
if ($t66) { break 3; }
continue 2;
} while (false);
break;
}
do {
$l8 = ($l10 + $l13) & 0xFFFFFFFF;
$t67 = ($l8 > $l1);
if ($t67) { break 1; }
$l11 = $l12;
$l1 = $l8;
break 2;
} while (false);
C11770::f11770(0, $l8, $l1, 1280080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 0;
$l8 = ($l5 - $l11) & 0xFFFFFFFF;
$l5 = (($l8 > $l5)) ? 0 : $l8;
do {
do {
do {
$t68 = ($l4 >> (29 & 31)) & 3;
if ($t68 === 0) { break 3; } elseif ($t68 === 1) { break 1; } elseif ($t68 === 2) { break 2; } elseif ($t68 === 3) { break 3; } else { break 3; }
} while (false);
$l13 = $l5;
break 2;
} while (false);
$l13 = ($l5 & 65534) >> (1 & 31);
} while (false);
$l7 = $l4 & 2097151;
$t69 = $l2 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l11 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l8 = unpack('V', $__astroCompiler_M, $t70)[1];
do {
$l9 = $l13 & 65535;
$t71 = ($l9 === 0);
if ($t71) { break 1; }
$t72 = $l11 + 16; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l14 = unpack('V', $__astroCompiler_M, $t72)[1];
$l6 = 0;
$l10 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t73 = (__indirect($l14, 'I32,I32->I32'))($l8, $l7);
$t74 = $t73;
if ($t74) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t75 = (($l6 & 65535) < $l9);
if ($t75) { continue 1; }
break;
}
} while (false);
$t76 = $l3 + 12; $t77 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 8; $t79 = $l0; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
do {
$t80 = $l3 + 16; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l6 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = ($l6 === 0);
if ($t81) { break 1; }
$t82 = $l11 + 12; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l9 = unpack('V', $__astroCompiler_M, $t82)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t83 = $l3 + 28; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l10 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l3 + 20; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = (__indirect($l9, 'I32,I32,I32->I32'))($l8, $l6, unpack('V', $__astroCompiler_M, $t84)[1]);
$t86 = $t85;
if ($t86) { break 3; }
do {
$t87 = ($l10 === 0);
if ($t87) { break 1; }
$t88 = (__indirect($l9, 'I32,I32,I32->I32'))($l8, 1279792, 3);
$t89 = $t88;
if ($t89) { break 4; }
} while (false);
C11840::f11840(($l3 + 16) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t90 = $l3 + 16; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l6 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = $l6;
if ($t91) { continue 1; }
break;
}
} while (false);
$l10 = 0;
$t92 = (($l13 & 65535) === ($l5 & 65535));
if ($t92) { break 2; }
$t93 = $l11 + 16; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l9 = unpack('V', $__astroCompiler_M, $t93)[1];
$l6 = 0;
$l14 = (($l5 - $l13) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t94 = (__indirect($l9, 'I32,I32->I32'))($l8, $l7);
$l10 = $t94;
$t95 = $l10;
if ($t95) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t96 = (($l6 & 65535) < $l14);
if ($t96) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l10;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
