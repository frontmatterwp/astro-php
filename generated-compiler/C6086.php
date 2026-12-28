<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6086 {
public static function f6086($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l8 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
do {
do {
do {
do {
do {
$t0 = ($l5 >= $l4);
if ($t0) { break 1; }
$l9 = ($l3 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = $l9 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l10 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l11 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l11 < 8);
if ($t5) { break 1; }
C6049::f6049(($l8 + 24) & 0xFFFFFFFF, $l0, $l9);
$t6 = $l8 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l8 + 16; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l8 + 24; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l8 + 8; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l8 + 44; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l8 + 56; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 36; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l8 + 48; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = C6053::f6053(($l8 + 8) & 0xFFFFFFFF, $l9);
$t19 = $t18;
if ($t19) { break 4; }
C11753::f11753(1155844, 37, 1155884);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t20 = $l6 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l12 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l11;
if ($t21) { break 2; }
break 7;
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t22 = $l6 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l12 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 0);
if ($t24) { break 6; }
} while (false);
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l8 + 16; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l8 + 8; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$l11 = ($l8 + 16) & 0xFFFFFFFF;
break 2;
} while (false);
$t31 = C6053::f6053(($l8 + 48) & 0xFFFFFFFF, $l9);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
$t33 = $l8 + 56; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l8 + 32; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l8 + 48; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l8 + 24; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
C6086::f6086(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t39 = $l8 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l8 + 32; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l8 + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l8 + 24; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
C6086::f6086(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
break 6;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t45 = $l8 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = ((unpack('V', $__astroCompiler_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
$t47 = $l8 + 16; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l5 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = ($l5 > 1);
if ($t48) { break 3; }
$t49 = ($l5 === 0);
if ($t49) { break 2; }
$t50 = $l8 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('V', $__astroCompiler_M, $t50)[1];
break 4;
} while (false);
$t51 = $l8 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = unpack('V', $__astroCompiler_M, $t51)[1];
if ($t52) { break 3; }
} while (false);
C11779::f11779(0, 0, 1155780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l8 + 16; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l8 + 56; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l8 + 8; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l8 + 48; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
C6085::f6085(($l8 + 24) & 0xFFFFFFFF, ($l8 + 48) & 0xFFFFFFFF, $l1);
$t59 = $l8 + 32; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l8 + 56; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l8 + 24; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l8 + 48; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l8 + 36; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l4 = unpack('V', $__astroCompiler_M, $t65)[1];
$l5 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t66 = ($l5 === 0);
if ($t66) { break 3; }
do {
$t67 = ($l7 === 0);
if ($t67) { break 1; }
$l3 = __divu($l4, $l7);
C3077::f3077($l6, ($l4 - (__mul32($l3, $l7))) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = $l3;
continue 2;
} while (false);
break;
}
C11820::f11820(1155812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l11; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l5 = unpack('V', $__astroCompiler_M, $t68)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t69 = ($l5 === 0);
if ($t69) { break 2; }
do {
$t70 = ($l7 === 0);
if ($t70) { break 1; }
$l4 = __divu($l5, $l7);
C3077::f3077($l6, ($l5 - (__mul32($l4, $l7))) & 0xFFFFFFFF);
$l5 = $l4;
continue 2;
} while (false);
break;
}
C11820::f11820(1155796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5974::f5974(($l8 + 8) & 0xFFFFFFFF);
$l5 = 0;
break 6;
} while (false);
$t71 = $l8 + 56; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l8 + 16; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l8 + 48; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l8 + 8; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1155900, 37, 1155940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l5, $l4, 1155828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
} while (false);
$l7 = ($l12 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t77 = $l9; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = ((unpack('V', $__astroCompiler_M, $t77)[1]) < $l7);
if ($t78) { break 1; }
$t79 = $l5;
if ($t79) { break 3; }
break 4;
} while (false);
C3077::f3077($l6, 0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5974::f5974($l0);
} while (false);
$__astroCompiler_G0 = ($l8 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
