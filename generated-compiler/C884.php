<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C884 {
public static function f884($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l0 + 393; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l4 + 156; $t2 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l6 = ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = $l4 + 152; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 148; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C887::f887(($l4 + 124) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
do {
do {
$t7 = $l5;
if ($t7) { break 1; }
$l7 = 0;
$t8 = $l4 + 132; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 128; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$l10 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l10 === $l6);
if ($t10) { break 3; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l3 = ($l10 + 4) & 0xFFFFFFFF;
do {
$t11 = $l10; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l11 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l11; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 1; }
$t14 = $l0 + 436; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = unpack('V', $__astroCompiler_M, $t14)[1];
if ($t15) { break 1; }
$t16 = $l11 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l10 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l10 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l12 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 148; $t19 = $l12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l10 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 152; $t22 = ($l12 + (unpack('V', $__astroCompiler_M, $t20)[1])) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = C743::f743(($l4 + 148) & 0xFFFFFFFF);
$l12 = $t23;
$l10 = ($l12 + 4294967287) & 0xFFFFFFFF;
$t24 = ($l10 > 23);
if ($t24) { break 2; }
$t25 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t25) { continue 1; }
break;
}
} while (false);
$t26 = ($l12 !== 4294967295);
if ($t26) { break 1; }
$t27 = C888::f888($l1, $l2, $l9, $l8, $l7);
$l12 = $t27;
$l10 = $l3;
$l7 = $l5;
$t28 = $l12;
if ($t28) { continue 2; }
} while (false);
C820::f820($l0, $l11);
$l10 = $l3;
$l7 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l4 + 164; $t30 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 156; $t32 = 0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 152; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 148; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l4 + 160; $t38 = ($l4 + 124) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C889::f889(($l4 + 136) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
$l11 = 0;
do {
$t39 = ($l2 === 0);
if ($t39) { break 1; }
$l12 = 0;
$l10 = $l1;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = 0;
do {
$t40 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = (unpack('V', $__astroCompiler_M, $t40)[1]); if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = (((((ord($__astroCompiler_M[$t41])) + 4294967291) & 0xFFFFFFFF) & 255) < 2);
if ($t42) { break 1; }
$t43 = C629::f629(($l4 + 136) & 0xFFFFFFFF, $l12, 1083340);
$t44 = $t43; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l7 = (ord($__astroCompiler_M[$t44])) ^ 1;
} while (false);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$l11 = ($l7 + $l11) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t45 = ($l2 !== $l12);
if ($t45) { continue 1; }
break;
}
} while (false);
$l13 = ($l0 + 144) & 0xFFFFFFFF;
$l14 = $l3 & ((int)(($l5 === 2)));
$l15 = (int)(($l11 === 1));
$l10 = $l1;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t46 = ($l10 === $l6);
if ($t46) { break 1; }
$l5 = ($l11 + 1) & 0xFFFFFFFF;
$l3 = ($l10 + 4) & 0xFFFFFFFF;
$t47 = $l10; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l7 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l7; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = ord($__astroCompiler_M[$t48]);
if ($t49) { break 4; }
$t50 = $l7 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l0 + 436; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = unpack('V', $__astroCompiler_M, $t51)[1];
if ($t52) { break 3; }
$t53 = $l8 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l10 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 148; $t55 = $l10; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l8 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l4 + 152; $t58 = ($l10 + (unpack('V', $__astroCompiler_M, $t56)[1])) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t59 = C743::f743(($l4 + 148) & 0xFFFFFFFF);
$l12 = $t59;
$l10 = ($l12 + 4294967287) & 0xFFFFFFFF;
$t60 = ($l10 > 23);
if ($t60) { break 3; }
$t61 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t61) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C302::f302(($l4 + 136) & 0xFFFFFFFF);
break 10;
} while (false);
$t62 = ($l12 !== 4294967295);
if ($t62) { break 1; }
$t63 = $l4 + 140; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l4 + 144; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = C888::f888($l1, $l2, unpack('V', $__astroCompiler_M, $t63)[1], unpack('V', $__astroCompiler_M, $t64)[1], $l11);
$l12 = $t65;
$l10 = $l3;
$l11 = $l5;
$t66 = $l12;
if ($t66) { continue 8; }
$t67 = $l7 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l8 = unpack('V', $__astroCompiler_M, $t67)[1];
} while (false);
do {
$t68 = ($l14 === 0);
if ($t68) { break 1; }
$t69 = $l8 + 8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l8 + 12; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
C7170::f7170(($l4 + 112) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t69)[1], unpack('V', $__astroCompiler_M, $t70)[1]);
$t71 = $l4 + 116; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = unpack('V', $__astroCompiler_M, $t71)[1];
if ($t72) { break 2; }
$t73 = $l7 + 4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l8 = unpack('V', $__astroCompiler_M, $t73)[1];
} while (false);
$t74 = $l8; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l8 + 4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t74)[1], unpack('V', $__astroCompiler_M, $t75)[1]);
$t76 = $l8 + 12; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l11 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l8 + 8; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l7 = unpack('V', $__astroCompiler_M, $t77)[1];
do {
do {
do {
$t78 = $l0 + 393; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$t79 = ord($__astroCompiler_M[$t78]);
if ($t79 === 0) { break 1; } elseif ($t79 === 1) { break 2; } elseif ($t79 === 2) { break 3; } else { break 1; }
} while (false);
C640::f640(($l4 + 148) & 0xFFFFFFFF, $l7, $l11);
C3367::f3367(($l4 + 8) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
$t80 = $l4 + 8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l4 + 12; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
C11382::f11382($l13, unpack('V', $__astroCompiler_M, $t80)[1], unpack('V', $__astroCompiler_M, $t81)[1]);
C140::f140(($l4 + 148) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t82 = $l0 + 436; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = unpack('V', $__astroCompiler_M, $t82)[1];
if ($t83) { break 1; }
$t84 = $l0 + 444; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$l8 = ord($__astroCompiler_M[$t84]);
$t85 = $l4 + 148; $t86 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 152; $t88 = ($l7 + $l11) & 0xFFFFFFFF; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t89 = C743::f743(($l4 + 148) & 0xFFFFFFFF);
$l12 = $t89;
$l10 = ($l12 + 4294967287) & 0xFFFFFFFF;
$t90 = ($l10 > 23);
if ($t90) { break 7; }
$t91 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t91) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C636::f636(($l4 + 192) & 0xFFFFFFFF, $l7, $l11);
break 6;
} while (false);
$t92 = $l0 + 436; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = unpack('V', $__astroCompiler_M, $t92)[1];
if ($t93) { break 2; }
$l8 = 0;
$t94 = $l4 + 156; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 148; $t97 = 17179869184; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l8;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t98 = ($l10 >= $l11);
if ($t98) { break 3; }
do {
do {
$l12 = ($l7 + $l10) & 0xFFFFFFFF;
$t99 = $l12; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$t100 = ((ord($__astroCompiler_M[$t99])) + 4294967286) & 0xFFFFFFFF;
if ($t100 === 0) { break 2; } elseif ($t100 === 1) { break 1; } elseif ($t100 === 2) { break 1; } elseif ($t100 === 3) { break 4; } else { break 1; }
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C691::f691(($l4 + 64) & 0xFFFFFFFF, $l7, $l11, $l8, $l10, 1088304);
$t101 = $l4 + 64; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l4 + 68; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
C692::f692(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t101)[1], unpack('V', $__astroCompiler_M, $t102)[1]);
$l8 = ($l10 + 1) & 0xFFFFFFFF;
continue 3;
} while (false);
C691::f691(($l4 + 72) & 0xFFFFFFFF, $l7, $l11, $l8, $l10, 1088320);
$t103 = $l4 + 72; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l4 + 76; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
C692::f692(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t103)[1], unpack('V', $__astroCompiler_M, $t104)[1]);
$l8 = ($l10 + 1) & 0xFFFFFFFF;
$t105 = ($l8 >= $l11);
if ($t105) { continue 2; }
$t106 = (($l12 + 1) & 0xFFFFFFFF); if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$l8 = (((ord($__astroCompiler_M[$t106])) === 10)) ? (($l10 + 2) & 0xFFFFFFFF) : $l8;
continue 2;
} while (false);
break;
}
C665::f665(($l4 + 104) & 0xFFFFFFFF, $l8, $l7, $l11, 1088288);
$t107 = $l4 + 104; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = $l4 + 108; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
C692::f692(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t107)[1], unpack('V', $__astroCompiler_M, $t108)[1]);
$t109 = $l4 + 148; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l4 + 192; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l4 + 156; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l8 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l4 + 200; $t114 = $l8; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l12 = ($l8 << (3 & 31)) & 0xFFFFFFFF;
$l9 = (0 - $l12) & 0xFFFFFFFF;
$t115 = $l4 + 196; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l7 = unpack('V', $__astroCompiler_M, $t115)[1];
$l16 = ($l7 + $l12) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = 0;
do {
$t116 = $l9;
if ($t116) { break 1; }
$l8 = 0;
break 3;
} while (false);
$l17 = ($l16 + 4294967288) & 0xFFFFFFFF;
$t117 = $l17; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l18 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l4 + 148; $t119 = $l18; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = (($l16 + 4294967292) & 0xFFFFFFFF); if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l4 + 152; $t122 = ($l18 + (unpack('V', $__astroCompiler_M, $t120)[1])) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l16 = $l17;
$t123 = C725::f725(($l4 + 148) & 0xFFFFFFFF);
$t124 = ($t123 === 0);
if ($t124) { continue 1; }
break;
}
} while (false);
C767::f767(($l4 + 208) & 0xFFFFFFFF, $l11);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t125 = ($l12 === 0);
if ($t125) { break 1; }
$t126 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l7 + 4; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
C118::f118(($l4 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t126)[1], unpack('V', $__astroCompiler_M, $t127)[1], 9, 1082335);
$t128 = $l10;
if ($t128) { break 2; }
break 3;
} while (false);
do {
do {
$t129 = $l4 + 216; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = ((unpack('V', $__astroCompiler_M, $t129)[1]) === 0);
if ($t130) { break 1; }
$t131 = $l4 + 216; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$t132 = $l4 + 176; $t133 = unpack('V', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l4 + 208; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l4 + 168; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
break 2;
} while (false);
$t137 = $l4 + 168; $t138 = 4294967295; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
C20::f20(($l4 + 208) & 0xFFFFFFFF);
} while (false);
C301::f301(($l4 + 192) & 0xFFFFFFFF);
break 6;
} while (false);
$t139 = $l4 + 228; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l4 + 232; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
C7393::f7393(($l4 + 96) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t139)[1], unpack('V', $__astroCompiler_M, $t140)[1], 32);
$t141 = $l4 + 96; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$t142 = $l4 + 100; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
C636::f636(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t141)[1], unpack('V', $__astroCompiler_M, $t142)[1]);
C20::f20(($l4 + 224) & 0xFFFFFFFF);
$t143 = $l4 + 156; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$t144 = $l4 + 232; $t145 = unpack('V', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l4 + 148; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
$t147 = $l4 + 224; $t148 = unpack('P', $__astroCompiler_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__st64($__astroCompiler_M, $t147, $t148);
} while (false);
do {
$t149 = ($l12 === 8);
if ($t149) { break 1; }
$t150 = $l4 + 228; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l4 + 232; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
C7175::f7175(($l4 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t150)[1], unpack('V', $__astroCompiler_M, $t151)[1], 32);
$t152 = $l4 + 88; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = $l4 + 92; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
C636::f636(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t152)[1], unpack('V', $__astroCompiler_M, $t153)[1]);
C20::f20(($l4 + 224) & 0xFFFFFFFF);
$t154 = $l4 + 156; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = $l4 + 232; $t156 = unpack('V', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l4 + 148; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
$t158 = $l4 + 224; $t159 = unpack('P', $__astroCompiler_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
__st64($__astroCompiler_M, $t158, $t159);
} while (false);
do {
$t160 = $l4 + 232; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l11 = unpack('V', $__astroCompiler_M, $t160)[1];
$t161 = ($l11 === 0);
if ($t161) { break 1; }
$t162 = $l4 + 228; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
C117::f117(($l4 + 208) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t162)[1], $l11);
$t163 = ($l8 === $l10);
if ($t163) { break 1; }
C728::f728(($l4 + 208) & 0xFFFFFFFF, 32);
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967288) & 0xFFFFFFFF;
C20::f20(($l4 + 224) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C820::f820($l0, $l7);
break 5;
} while (false);
C636::f636(($l4 + 168) & 0xFFFFFFFF, $l7, $l11);
} while (false);
$t164 = $l4 + 168; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$t165 = ((unpack('V', $__astroCompiler_M, $t164)[1]) === 4294967295);
if ($t165) { break 3; }
$t166 = $l4 + 176; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l10 = unpack('V', $__astroCompiler_M, $t166)[1];
$t167 = $l4 + 232; $t168 = $l10; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 168; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l4 + 224; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l4 + 228; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
C640::f640(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t172)[1], $l10);
C3367::f3367(($l4 + 80) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
$t173 = $l4 + 80; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$t174 = $l4 + 84; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
C11382::f11382($l13, unpack('V', $__astroCompiler_M, $t173)[1], unpack('V', $__astroCompiler_M, $t174)[1]);
C140::f140(($l4 + 148) & 0xFFFFFFFF);
C20::f20(($l4 + 224) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t175 = ($l12 === 4294967295);
if ($t175) { break 1; }
C636::f636(($l4 + 208) & 0xFFFFFFFF, $l7, $l11);
$t176 = $l4 + 212; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l12 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = $l4 + 216; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l10 = unpack('V', $__astroCompiler_M, $t177)[1];
C4686::f4686(($l4 + 56) & 0xFFFFFFFF, $l12, $l10);
$t178 = $l4 + 60; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l7 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = ($l10 !== $l7);
if ($t179) { break 2; }
break 3;
} while (false);
$t180 = $l15;
if ($t180) { break 4; }
$t181 = $l8 & 1;
if ($t181) { break 4; }
C636::f636(($l4 + 192) & 0xFFFFFFFF, 1082335, 1);
break 3;
} while (false);
$l10 = ($l10 - $l7) & 0xFFFFFFFF;
C834::f834(($l4 + 48) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, $l10, 1088240);
$t182 = $l4 + 48; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l4 + 52; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = C90::f90(unpack('V', $__astroCompiler_M, $t182)[1], unpack('V', $__astroCompiler_M, $t183)[1], 10);
$l12 = $t184;
$t185 = $l4 + 188; $t186 = 1; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l4 + 184; $t188 = ($l12) ? 1083929 : 1082335; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$__astroCompiler_M[$t187] = chr($t188 & 255); $__astroCompiler_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroCompiler_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroCompiler_M[$t187 + 3] = chr(($t188 >> 24) & 255);
C890::f890(($l4 + 40) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, $l10, 1088256);
$t189 = $l4 + 40; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l4 + 168; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l4 + 160; $t193 = 10; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l4 + 152; $t195 = 10; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l4 + 156; $t197 = ($l4 + 168) & 0xFFFFFFFF; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l4 + 148; $t199 = ($l4 + 184) & 0xFFFFFFFF; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
C635::f635(($l4 + 224) & 0xFFFFFFFF, 1048619, ($l4 + 148) & 0xFFFFFFFF);
C20::f20(($l4 + 208) & 0xFFFFFFFF);
$t200 = $l4 + 232; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$l10 = unpack('V', $__astroCompiler_M, $t200)[1];
$t201 = $l4 + 216; $t202 = $l10; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l4 + 224; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l4 + 208; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l4 + 212; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$l12 = unpack('V', $__astroCompiler_M, $t206)[1];
} while (false);
C7174::f7174(($l4 + 32) & 0xFFFFFFFF, $l12, $l10);
$t207 = $l4 + 36; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l10 = unpack('V', $__astroCompiler_M, $t207)[1];
$t208 = $l4 + 188; $t209 = $l10; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l4 + 32; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l4 + 184; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
do {
$t213 = $l4 + 216; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$t214 = ($l10 === (unpack('V', $__astroCompiler_M, $t213)[1]));
if ($t214) { break 1; }
C890::f890(($l4 + 24) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, $l10, 1088272);
$t215 = $l4 + 24; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$t216 = $l4 + 28; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$t217 = C90::f90(unpack('V', $__astroCompiler_M, $t215)[1], unpack('V', $__astroCompiler_M, $t216)[1], 10);
$l10 = $t217;
$t218 = $l4 + 172; $t219 = 1; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l4 + 168; $t221 = ($l10) ? 1083929 : 1082335; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$__astroCompiler_M[$t220] = chr($t221 & 255); $__astroCompiler_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroCompiler_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroCompiler_M[$t220 + 3] = chr(($t221 >> 24) & 255);
$t222 = $l4 + 160; $t223 = 10; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l4 + 152; $t225 = 10; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l4 + 156; $t227 = ($l4 + 168) & 0xFFFFFFFF; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l4 + 148; $t229 = ($l4 + 184) & 0xFFFFFFFF; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
C635::f635(($l4 + 224) & 0xFFFFFFFF, 1048619, ($l4 + 148) & 0xFFFFFFFF);
C20::f20(($l4 + 208) & 0xFFFFFFFF);
$t230 = $l4 + 232; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$l10 = unpack('V', $__astroCompiler_M, $t230)[1];
$t231 = $l4 + 216; $t232 = $l10; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255); $__astroCompiler_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroCompiler_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroCompiler_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l4 + 224; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
$t234 = $l4 + 208; $t235 = unpack('P', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
__st64($__astroCompiler_M, $t234, $t235);
} while (false);
do {
$t236 = ($l10 === 0);
if ($t236) { break 1; }
$t237 = $l4 + 216; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$t238 = $l4 + 200; $t239 = unpack('V', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l4 + 208; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
$t241 = $l4 + 192; $t242 = unpack('P', $__astroCompiler_M, $t240)[1]; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
__st64($__astroCompiler_M, $t241, $t242);
break 2;
} while (false);
$t243 = $l4 + 192; $t244 = 4294967295; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
C20::f20(($l4 + 208) & 0xFFFFFFFF);
} while (false);
$t245 = $l4 + 192; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$t246 = ((unpack('V', $__astroCompiler_M, $t245)[1]) === 4294967295);
if ($t246) { break 1; }
$t247 = $l4 + 200; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l10 = unpack('V', $__astroCompiler_M, $t247)[1];
$t248 = $l4 + 232; $t249 = $l10; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$__astroCompiler_M[$t248] = chr($t249 & 255); $__astroCompiler_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroCompiler_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroCompiler_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l4 + 192; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l4 + 224; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l4 + 228; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
C640::f640(($l4 + 148) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t253)[1], $l10);
C3367::f3367(($l4 + 16) & 0xFFFFFFFF, ($l4 + 148) & 0xFFFFFFFF);
$t254 = $l4 + 16; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$t255 = $l4 + 20; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
C11382::f11382($l13, unpack('V', $__astroCompiler_M, $t254)[1], unpack('V', $__astroCompiler_M, $t255)[1]);
C140::f140(($l4 + 148) & 0xFFFFFFFF);
C20::f20(($l4 + 224) & 0xFFFFFFFF);
} while (false);
$l10 = $l3;
$l11 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C302::f302(($l4 + 124) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l4 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
