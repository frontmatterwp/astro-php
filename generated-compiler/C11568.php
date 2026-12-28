<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11568 {
public static function f11568($l0, $l1) {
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
$l10 = 0;
$l2 = 255;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 === 3);
if ($t1) { break 1; }
$t2 = $l1 + 29; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$l5 = $l4 & 255;
$t3 = ($l5 === 3);
if ($t3) { break 1; }
$t4 = ($l3 > $l5);
if ($t4) { break 1; }
$t5 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
do {
$t8 = $l1 + 30; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (ord($__astroCompiler_M[$t8])) & 1;
if ($t9) { break 1; }
$l8 = $l7;
break 2;
} while (false);
do {
$t10 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t10 === 0) { break 7; } elseif ($t10 === 1) { break 1; } else { break 8; }
} while (false);
do {
$t11 = $l7;
if ($t11) { break 1; }
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
break 9;
} while (false);
$l6 = (int)((($l4 & 255) < 2));
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l5;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = 1;
do {
$t14 = (($l8 + $l3) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 47);
if ($t15) { break 1; }
$l5 = 1;
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t16 = ($l7 !== $l3);
if ($t16) { continue 1; }
break;
}
$l5 = 0;
$l3 = $l7;
} while (false);
$l2 = 255;
do {
do {
do {
do {
do {
$t17 = $l3;
if ($t17 === 0) { break 5; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 1; } else { break 3; }
} while (false);
$t18 = $l8; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 46);
if ($t19) { break 2; }
$t20 = $l8 + 1; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) !== 46);
if ($t21) { break 2; }
$l2 = 8;
break 3;
} while (false);
$t22 = $l8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 46);
if ($t23) { break 3; }
} while (false);
$l2 = 9;
} while (false);
$l9 = 0;
} while (false);
$l10 = ($l5 + $l3) & 0xFFFFFFFF;
$t24 = ($l7 < $l10);
if ($t24) { break 5; }
$l7 = ($l7 - $l10) & 0xFFFFFFFF;
$t25 = $l1 + 4; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l5 = ($l8 + $l10) & 0xFFFFFFFF;
$t27 = $l1; $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = ($l9 === 0);
if ($t29) { break 3; }
do {
$t30 = $l6;
if ($t30) { break 1; }
$t31 = ($l7 === 0);
if ($t31) { break 10; }
continue 2;
} while (false);
break;
}
$t32 = $l0 + 8; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 255; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
return;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t38 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 2; } else { break 10; }
} while (false);
$t39 = $l1 + 28; $t40 = 2; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
do {
do {
do {
$t41 = $l8;
if ($t41 === 0) { break 5; } elseif ($t41 === 1) { break 2; } else { break 1; }
} while (false);
$t42 = $l5; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((ord($__astroCompiler_M[$t42])) !== 46);
if ($t43) { break 4; }
$t44 = $l5 + 1; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = ((ord($__astroCompiler_M[$t44])) === 47);
if ($t45) { break 2; }
break 4;
} while (false);
$l8 = 1;
$t46 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) !== 46);
if ($t47) { break 3; }
} while (false);
do {
$t48 = ($l7 === 0);
if ($t48) { break 1; }
$t49 = $l1 + 4; $t50 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1; $t52 = ($l5 + 1) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l0; $t54 = 7; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
return;
} while (false);
C11770::f11770(1, 0, 0, 1236012);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t55 = ($l8 === 0);
if ($t55) { break 1; }
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = 1;
do {
$t56 = (($l5 + $l3) & 0xFFFFFFFF); if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ((ord($__astroCompiler_M[$t56])) !== 47);
if ($t57) { break 1; }
$l7 = 1;
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t58 = ($l8 !== $l3);
if ($t58) { continue 1; }
break;
}
$l7 = 0;
$l3 = $l8;
} while (false);
$l6 = 255;
do {
do {
$t59 = $l3;
if ($t59 === 0) { break 6; } elseif ($t59 === 1) { break 1; } elseif ($t59 === 2) { break 2; } else { break 4; }
} while (false);
$t60 = $l5; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ((ord($__astroCompiler_M[$t60])) === 46);
if ($t61) { break 5; }
break 3;
} while (false);
$t62 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t62])) !== 46);
if ($t63) { break 2; }
$t64 = $l5 + 1; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) !== 46);
if ($t65) { break 2; }
$l6 = 8;
break 3;
} while (false);
$t66 = $l1 + 28; $t67 = 3; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = $l0; $t69 = 255; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
return;
} while (false);
$l6 = 9;
} while (false);
$l9 = 0;
} while (false);
$t70 = $l0 + 8; $t71 = $l3; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0 + 4; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
do {
$l10 = ($l7 + $l3) & 0xFFFFFFFF;
$t74 = ($l8 >= $l10);
if ($t74) { break 1; }
$l2 = $l6;
$l7 = $l8;
break 7;
} while (false);
$l7 = ($l8 - $l10) & 0xFFFFFFFF;
$t75 = $l1 + 4; $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l5 = ($l5 + $l10) & 0xFFFFFFFF;
$t77 = $l1; $t78 = $l5; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l8 = $l7;
$l2 = $l6;
$t79 = ($l9 === 0);
if ($t79) { break 4; }
} while (false);
$l2 = 255;
$l3 = 2;
$t80 = (($l4 & 255) < 2);
if ($t80) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l0 + 8; $t82 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0 + 4; $t84 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
$t85 = $l0; $t86 = $l2; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
return;
} while (false);
$t87 = $l0 + 8; $t88 = $l3; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 4; $t90 = $l8; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
$t91 = $l0; $t92 = $l2; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
C11770::f11770($l10, $l7, $l7, 1236044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t93 = $l1 + 28; $t94 = 2; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
do {
$t95 = ($l7 === 0);
if ($t95) { break 1; }
$t96 = $l1 + 4; $t97 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1; $t99 = ($l5 + 1) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0; $t101 = 6; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255);
return;
} while (false);
C11770::f11770(1, 0, 0, 1236028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = $l0; $t103 = $l6; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
C11753::f11753(1234948, 40, 1236060);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t104 = $l0 + 8; $t105 = $l3; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = $l8; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 28; $t109 = 3; if ($t108 < 0 || $t108 + 1 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255);
$t110 = $l0; $t111 = 255; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
