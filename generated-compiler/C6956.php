<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6956 {
public static function f6956($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = C6920::f6920($l1, 60);
$t2 = $t1;
if ($t2) { break 1; }
$l1 = 0;
$t3 = $l0 + 4; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 2;
} while (false);
$t5 = $l1 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
C6937::f6937(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t6 = $l2 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l2 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C6964::f6964(unpack('V', $__astroCompiler_M, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
C6938::f6938($l1);
break 2;
} while (false);
do {
$t11 = C6920::f6920($l1, 92);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 3; }
C6937::f6937(($l2 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 1);
if ($t17) { break 3; }
$t18 = $l2 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = C6965::f6965($l6);
$t20 = ($t19 === 0);
if ($t20) { break 3; }
C6966::f6966(($l2 + 32) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) !== 1);
if ($t22) { break 3; }
$t23 = $l2 + 36; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = C6967::f6967($l7);
$t25 = ($t24 === 0);
if ($t25) { break 3; }
C6938::f6938($l1);
C6938::f6938($l1);
do {
$l6 = ((((($l6 << (10 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t26 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t26) { break 1; }
$t27 = C6925::f6925($l6);
$t28 = $t27;
if ($t28) { break 3; }
} while (false);
$t29 = $l1 + 56; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l1 + 24; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C6968::f6968(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t30)[1])) & 0xFFFFFFFF);
$l6 = $t31;
break 6;
} while (false);
C6969::f6969(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t32 = $l2 + 60; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
do {
$t33 = $l2 + 56; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l7;
if ($t34 === 0) { break 5; } elseif ($t34 === 1) { break 1; } elseif ($t34 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t35 = C6964::f6964($l6);
$t36 = $t35;
if ($t36) { break 1; }
$t37 = $l1 + 56; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l1 + 24; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C6970::f6970(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t38)[1])) & 0xFFFFFFFF);
$l6 = $t39;
break 6;
} while (false);
$t40 = ($l7 === 2);
if ($t40) { break 5; }
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t41 = $l2 + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) !== 1);
if ($t42) { break 1; }
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C6971::f6971(unpack('V', $__astroCompiler_M, $t43)[1]);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
C6938::f6938($l1);
continue 2;
} while (false);
$t46 = $l1 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l7 = unpack('V', $__astroCompiler_M, $t46)[1];
do {
$t47 = C6920::f6920($l1, 92);
$t48 = $t47;
if ($t48) { break 1; }
$t49 = $l1 + 24; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l5 = unpack('V', $__astroCompiler_M, $t49)[1];
do {
$t50 = $l1 + 48; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ord($__astroCompiler_M[$t50]);
if ($t51) { break 1; }
C6937::f6937(($l2 + 16) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 16; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) !== 1);
if ($t53) { break 1; }
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = C6965::f6965($l6);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
C6966::f6966(($l2 + 8) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) !== 1);
if ($t58) { break 1; }
$t59 = $l2 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l7 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = C6967::f6967($l7);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
C6938::f6938($l1);
C6938::f6938($l1);
do {
$l6 = ((((($l6 << (10 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t62 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t62) { break 1; }
$t63 = C6926::f6926($l6);
$t64 = $t63;
if ($t64) { continue 4; }
} while (false);
$t65 = $l1 + 56; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l6 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l1 + 24; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = C6968::f6968(($l6 + $l5) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t66)[1])) & 0xFFFFFFFF);
$l6 = $t67;
break 7;
} while (false);
C6939::f6939($l2, $l1, $l4, $l5);
$t68 = $l2 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l6 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l7 = unpack('V', $__astroCompiler_M, $t69)[1];
do {
$t70 = C6920::f6920($l1, 62);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = $l1 + 24; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l5 = unpack('V', $__astroCompiler_M, $t72)[1];
break 4;
} while (false);
$t73 = $l0 + 4; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0 + 8; $t76 = $l6; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l1 = 0;
break 7;
} while (false);
C6969::f6969(($l2 + 56) & 0xFFFFFFFF, $l1, 1);
$t77 = $l2 + 60; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l6 = unpack('V', $__astroCompiler_M, $t77)[1];
do {
$t78 = $l2 + 56; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l5 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l5;
if ($t79 === 0) { break 4; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 6; } else { break 1; }
} while (false);
do {
$t80 = C6971::f6971($l6);
$t81 = $t80;
if ($t81) { break 1; }
$t82 = $l1 + 56; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l6 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l1 + 24; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = C6970::f6970(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t83)[1])) & 0xFFFFFFFF);
$l6 = $t84;
break 6;
} while (false);
$t85 = ($l5 !== 2);
if ($t85) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = $l1 + 56; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l1 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = C6949::f6949(($l1 + $l3) & 0xFFFFFFFF, ($l1 + $l5) & 0xFFFFFFFF, 1161548, 20);
$t88 = $l0 + 4; $t89 = $t87; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l1 = 1;
break 4;
} while (false);
$t90 = $l1 + 56; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l6 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = $l1 + 24; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = C6970::f6970(($l6 + $l7) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t91)[1])) & 0xFFFFFFFF);
$l6 = $t92;
break 2;
} while (false);
$t93 = $l1 + 56; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l6 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l1 + 24; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$t95 = C6970::f6970(($l6 + $l4) & 0xFFFFFFFF, ($l6 + (unpack('V', $__astroCompiler_M, $t94)[1])) & 0xFFFFFFFF);
$l6 = $t95;
} while (false);
$t96 = $l0 + 4; $t97 = $l6; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l1 = 1;
} while (false);
$t98 = $l0; $t99 = $l1; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
