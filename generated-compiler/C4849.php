<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4849 {
public static function f4849($l0, $l1, $l2) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__astroCompiler_G0 - 592) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 360; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 356; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 212; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 392; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 216; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 401; $t11 = (ord($__astroCompiler_M[$t9])) ? 39 : 34; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C7306::f7306($l5, $l4);
$l6 = ($l2 + 16) & 0xFFFFFFFF;
C5931::f5931(($l3 + 120) & 0xFFFFFFFF, $l6);
$t12 = $l3 + 124; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 120; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 342; $t15 = 0; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l3 + 340; $t17 = 0; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l3 + 328; $t19 = 2147483648; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l8 = ($l1 + 180) & 0xFFFFFFFF;
do {
do {
do {
$t20 = $l1 + 204; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
$t22 = $l1 + 205; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (ord($__astroCompiler_M[$t22])) & 255;
if ($t23) { break 1; }
$t24 = $l1 + 206; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = (ord($__astroCompiler_M[$t24])) & 255;
if ($t25) { break 1; }
$t26 = C4850::f4850(($l1 + 192) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF);
$t27 = $t26;
if ($t27) { break 2; }
} while (false);
$l7 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l1 + 340) & 0xFFFFFFFF;
$l10 = ($l1 + 192) & 0xFFFFFFFF;
C4725::f4725(($l3 + 328) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t28 = ($l7 === 0);
if ($t28) { break 3; }
do {
$t29 = (($l4 + 15) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l11 = ord($__astroCompiler_M[$t29]);
$t30 = (($l11 & 254) === 4);
if ($t30) { break 1; }
$t31 = (($l4 + 13) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ord($__astroCompiler_M[$t31]);
if ($t32) { break 1; }
$l12 = 0;
do {
$t33 = C4832::f4832($l4);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = C4851::f4851($l10);
$l12 = $t35;
} while (false);
$t36 = $l1 + 205; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l12 = $l12 | (((int)((($l11 & 14) === 2))) & (ord($__astroCompiler_M[$t36])));
do {
do {
$t37 = ($l11 < 4);
if ($t37) { break 1; }
$t38 = $l1 + 206; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) | $l12) & 1;
if ($t39) { break 2; }
break 3;
} while (false);
do {
$t40 = ($l11 === 0);
if ($t40) { break 1; }
$t41 = $l12;
if ($t41) { break 2; }
break 3;
} while (false);
$t42 = $l1 + 204; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((($l12 | (ord($__astroCompiler_M[$t42]))) & 1) === 0);
if ($t43) { break 2; }
} while (false);
$t44 = (($l4 + 8) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C4835::f4835(($l3 + 328) & 0xFFFFFFFF, $l9, unpack('V', $__astroCompiler_M, $t44)[1]);
do {
do {
$t45 = $l3 + 340; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l11 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l11 === 0);
if ($t46) { break 1; }
$t47 = $l3 + 328; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$l19 = unpack('P', $__astroCompiler_M, $t47)[1];
$t48 = $l3 + 336; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l12 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 340; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l3 + 332; $t52 = 17179869184; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l3 + 328; $t54 = $l12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = C4852::f4852($l11, $l19, ($l3 + 328) & 0xFFFFFFFF);
$l11 = $t55;
break 2;
} while (false);
$t56 = $l3 + 328; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l11 = unpack('V', $__astroCompiler_M, $t56)[1];
} while (false);
C4853::f4853(($l11 + 4294967284) & 0xFFFFFFFF, $l4);
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4725::f4725(($l3 + 328) & 0xFFFFFFFF);
} while (false);
do {
$t57 = $l8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) === 4294967295);
if ($t58) { break 1; }
$t59 = $l2 + 12; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l10 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l2 + 8; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l13 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l1 + 188; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l14 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l1 + 184; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l15 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l3 + 420; $t64 = 0; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = 0 + 1139736; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$l19 = unpack('P', $__astroCompiler_M, $t65)[1];
$t66 = $l3 + 388; $t67 = $l19; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = 0 + 1139744; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$l20 = unpack('P', $__astroCompiler_M, $t68)[1];
$t69 = $l3 + 396; $t70 = $l20; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l3 + 344; $t72 = 4; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l3 + 336; $t74 = 0; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 328; $t76 = 17179869184; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 404; $t78 = $l19; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 412; $t80 = $l20; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l3 + 376; $t82 = 4294967295; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 368; $t84 = 4; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l3 + 360; $t86 = 0; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l3 + 352; $t88 = 17179869184; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l3 + 300; $t90 = 0; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 292; $t92 = 17179869184; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 312; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 304; $t96 = 17179869184; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
C3928::f3928(($l3 + 112) & 0xFFFFFFFF, 16, 4, 4);
$t97 = $l3 + 324; $t98 = 0; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 112; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l3 + 316; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$l7 = 0;
$l4 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t102 = ($l4 !== $l7);
if ($t102) { break 1; }
C4559::f4559(($l3 + 292) & 0xFFFFFFFF);
} while (false);
$t103 = $l3 + 296; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l7 = ((unpack('V', $__astroCompiler_M, $t103)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t104 = $l7 + 4; $t105 = 0; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l7; $t107 = $l9; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 300; $t109 = ($l4 + 1) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
C799::f799(($l3 + 104) & 0xFFFFFFFF, $l9, $l13, $l10, 1140204);
$t110 = $l3 + 108; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l16 = unpack('V', $__astroCompiler_M, $t110)[1];
$l12 = (0 - $l16) & 0xFFFFFFFF;
$l4 = 4294967295;
$t111 = $l3 + 104; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l11 = unpack('V', $__astroCompiler_M, $t111)[1];
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t112 = ((($l12 + $l4) & 0xFFFFFFFF) === 4294967295);
if ($t112) { break 2; }
do {
do {
do {
do {
$t113 = (((($l11 + $l4) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 1 > $__astroCompiler_N) __oob($t113);
$l7 = ord($__astroCompiler_M[$t113]);
$t114 = ($l7 + 4294967286) & 0xFFFFFFFF;
if ($t114 === 0) { break 2; } elseif ($t114 === 1) { break 4; } elseif ($t114 === 2) { break 4; } elseif ($t114 === 3) { break 1; } else { break 4; }
} while (false);
$l7 = ($l4 + 2) & 0xFFFFFFFF;
$t115 = $l3 + 488; $t116 = (($l7 < $l16)) ? (($l7 + $l11) & 0xFFFFFFFF) : 0; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = C4824::f4824(($l3 + 488) & 0xFFFFFFFF, 1140224);
$l4 = ($t117) ? (($l4 + 3) & 0xFFFFFFFF) : $l7;
break 2;
} while (false);
$l4 = ($l4 + 2) & 0xFFFFFFFF;
} while (false);
$l9 = ($l4 + $l9) & 0xFFFFFFFF;
break 6;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t118 = (__s32((__s8_32($l7 & 255))) > __s32(4294967295));
if ($t118) { continue 1; }
break;
}
$t119 = $l3 + 300; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l7 = unpack('V', $__astroCompiler_M, $t119)[1];
$t120 = ($l7 === 0);
if ($t120) { break 3; }
$t121 = $l3 + 296; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = $l3 + 312; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = (((((unpack('V', $__astroCompiler_M, $t121)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); $t124 = (unpack('V', $__astroCompiler_M, $t122)[1]) ^ 4294967295; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
C4854::f4854(($l3 + 96) & 0xFFFFFFFF, $l13, $l10, ($l9 + $l4) & 0xFFFFFFFF, 1140244);
$t125 = $l3 + 100; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l17 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l3 + 96; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l18 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l3 + 136; $t128 = 0; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l3 + 132; $t130 = ($l18 + $l17) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 128; $t132 = $l18; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$l11 = $l4;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C4687::f4687(($l3 + 88) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
do {
do {
do {
$t133 = $l3 + 92; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$l7 = unpack('V', $__astroCompiler_M, $t133)[1];
$t134 = ($l7 === 4294967295);
if ($t134) { break 1; }
do {
do {
$t135 = ($l7 >= 128);
if ($t135) { break 1; }
$l12 = 1;
break 2;
} while (false);
do {
$t136 = ($l7 >= 2048);
if ($t136) { break 1; }
$l12 = 2;
break 2;
} while (false);
$l12 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t137 = $l3 + 88; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l16 = unpack('V', $__astroCompiler_M, $t137)[1];
C4714::f4714(($l3 + 316) & 0xFFFFFFFF, $l12, $l11);
$t138 = ($l7 + 4294967286) & 0xFFFFFFFF;
if ($t138 === 0) { break 5; } elseif ($t138 === 1) { break 3; } elseif ($t138 === 2) { break 3; } elseif ($t138 === 3) { break 7; } else { break 2; }
} while (false);
C4855::f4855(($l3 + 316) & 0xFFFFFFFF, $l11);
$t139 = $l3 + 324; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l3 + 496; $t141 = unpack('V', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 316; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l3 + 488; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
C4856::f4856(($l3 + 72) & 0xFFFFFFFF, ($l3 + 488) & 0xFFFFFFFF);
$t145 = $l3 + 168; $t146 = $l4; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l3 + 72; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l3 + 160; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
C4836::f4836(($l3 + 304) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t150 = $l3 + 292; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l3 + 264; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l3 + 300; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l3 + 272; $t155 = unpack('V', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 304; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l3 + 276; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l3 + 312; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l3 + 284; $t161 = unpack('V', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
break 9;
} while (false);
$t162 = ((($l7 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t162) { break 4; }
} while (false);
$l11 = (((($l7 < 65536)) ? 1 : 2) + $l11) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l16 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l7 = ($l16 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l16 + 1) & 0xFFFFFFFF;
$t163 = $l3 + 488; $t164 = (($l7 < $l17)) ? (($l18 + $l7) & 0xFFFFFFFF) : 0; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = C4824::f4824(($l3 + 488) & 0xFFFFFFFF, 1140224);
$t166 = ($t165 === 0);
if ($t166) { break 1; }
C4855::f4855(($l3 + 316) & 0xFFFFFFFF, ($l11 + 1) & 0xFFFFFFFF);
$l7 = ($l16 + 2) & 0xFFFFFFFF;
} while (false);
C4857::f4857(($l3 + 488) & 0xFFFFFFFF, ($l3 + 316) & 0xFFFFFFFF);
C4856::f4856(($l3 + 80) & 0xFFFFFFFF, ($l3 + 488) & 0xFFFFFFFF);
$t167 = $l3 + 80; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
$t168 = $l3 + 160; $t169 = unpack('P', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l3 + 168; $t171 = $l4; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
C4836::f4836(($l3 + 304) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t172 = $l3 + 324; $t173 = 0; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$l9 = ((($l7 + $l9) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
break 4;
} while (false);
$t174 = $l3 + 300; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = $l3 + 272; $t176 = unpack('V', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l3 + 292; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l3 + 264; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l3 + 304; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l3 + 276; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l3 + 312; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = $l3 + 284; $t185 = unpack('V', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
C4679::f4679(($l3 + 316) & 0xFFFFFFFF);
C869::f869(($l3 + 316) & 0xFFFFFFFF);
} while (false);
C11729::f11729(($l3 + 488) & 0xFFFFFFFF, $l15, $l14);
C3367::f3367(($l3 + 64) & 0xFFFFFFFF, ($l3 + 488) & 0xFFFFFFFF);
$t186 = $l3 + 64; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$t187 = $l3 + 68; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = C5120::f5120(($l3 + 328) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t186)[1], unpack('V', $__astroCompiler_M, $t187)[1], $l13, $l10);
$l4 = $t188;
C4707::f4707(($l3 + 488) & 0xFFFFFFFF);
__copy($__astroCompiler_M, ($l3 + 488) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, 100);
$t189 = $l3 + 264; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l3 + 164; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l3 + 272; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l3 + 172; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
$t195 = $l3 + 280; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l3 + 180; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l3 + 160; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l3 + 128; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l3 + 168; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l3 + 136; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l3 + 176; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l3 + 144; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
$t207 = $l3 + 184; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$t208 = $l3 + 152; $t209 = unpack('V', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
C4719::f4719($l1);
$t210 = $l1; $t211 = 0; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l3 + 128; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l1 + 4; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l3 + 136; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l1 + 12; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = $l3 + 144; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l1 + 20; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l3 + 152; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$t222 = $l1 + 28; $t223 = unpack('V', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
__copy($__astroCompiler_M, ($l1 + 32) & 0xFFFFFFFF, ($l3 + 488) & 0xFFFFFFFF, 100);
$t224 = $l1 + 144; $t225 = 0; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l1 + 140; $t227 = $l4; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l1 + 136; $t229 = $l10; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroCompiler_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroCompiler_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l1 + 132; $t231 = $l13; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l1 + 152; $t233 = 0; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
break 4;
} while (false);
C11809::f11809(1140228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t234 = $l3 + 292; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$l7 = unpack('V', $__astroCompiler_M, $t234)[1];
$t235 = $l3 + 300; if ($t235 < 0 || $t235 + 4 > $__astroCompiler_N) __oob($t235);
$l4 = unpack('V', $__astroCompiler_M, $t235)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
C4858::f4858($l2, $l1, 0);
$l11 = 4;
$l4 = 0;
do {
$t236 = $l1 + 192; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l13 = unpack('V', $__astroCompiler_M, $t236)[1];
$t237 = (__s32($l13) < __s32(2147483650));
if ($t237) { break 1; }
$l16 = ($l1 + 192) & 0xFFFFFFFF;
$t238 = 0 + 1139744; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
$t239 = $l3 + 168; $t240 = unpack('P', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
__st64($__astroCompiler_M, $t239, $t240);
$t241 = 0 + 1139736; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
$t242 = $l3 + 160; $t243 = unpack('P', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
__st64($__astroCompiler_M, $t242, $t243);
$t244 = $l3 + 272; $t245 = 0; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$__astroCompiler_M[$t244] = chr($t245 & 255); $__astroCompiler_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroCompiler_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroCompiler_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l3 + 264; $t247 = 17179869184; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l2 + 8; if ($t248 < 0 || $t248 + 4 > $__astroCompiler_N) __oob($t248);
$l10 = unpack('V', $__astroCompiler_M, $t248)[1];
$t249 = $l2 + 12; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l2 = unpack('V', $__astroCompiler_M, $t249)[1];
C5931::f5931(($l3 + 56) & 0xFFFFFFFF, $l6);
$t250 = $l3 + 56; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$l12 = unpack('V', $__astroCompiler_M, $t250)[1];
$t251 = $l3 + 60; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$l9 = ($l12 + (((unpack('V', $__astroCompiler_M, $t251)[1]) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$l11 = $l12;
$t252 = ($l11 === $l9);
if ($t252) { break 1; }
$l12 = ($l11 + 16) & 0xFFFFFFFF;
$t253 = C4832::f4832($l11);
$t254 = ($t253 === 0);
if ($t254) { continue 4; }
$t255 = $l11; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$t256 = $l11 + 4; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
C7106::f7106(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t255)[1], unpack('V', $__astroCompiler_M, $t256)[1], $l10, $l2);
$t257 = $l3 + 128; $t258 = 4294967295; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$__astroCompiler_M[$t257] = chr($t258 & 255); $__astroCompiler_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroCompiler_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroCompiler_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l3 + 48; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
$t260 = $l3 + 132; $t261 = unpack('P', $__astroCompiler_M, $t259)[1]; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
__st64($__astroCompiler_M, $t260, $t261);
$t262 = $l11 + 12; if ($t262 < 0 || $t262 + 1 > $__astroCompiler_N) __oob($t262);
$t263 = ((ord($__astroCompiler_M[$t262])) !== 2);
if ($t263) { break 3; }
C3367::f3367(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t264 = $l3 + 44; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
C3928::f3928(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t264)[1], 1, 1);
$t265 = $l3 + 496; $t266 = 0; if ($t265 < 0 || $t265 + 4 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255); $__astroCompiler_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroCompiler_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroCompiler_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l3 + 32; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l3 + 488; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
C3367::f3367(($l3 + 24) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t270 = $l3 + 24; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
$t271 = $l3 + 328; $t272 = unpack('P', $__astroCompiler_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
__st64($__astroCompiler_M, $t271, $t272);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C7082::f7082(($l3 + 16) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF);
$t273 = $l3 + 16; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$l4 = unpack('V', $__astroCompiler_M, $t273)[1];
$t274 = ($l4 === 0);
if ($t274) { break 3; }
do {
$t275 = $l3 + 20; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$l7 = unpack('V', $__astroCompiler_M, $t275)[1];
$t276 = C7186::f7186($l4, $l7, 1140408, 2);
$t277 = $t276;
if ($t277) { break 1; }
C4834::f4834(($l3 + 488) & 0xFFFFFFFF, 9);
} while (false);
C4686::f4686(($l3 + 8) & 0xFFFFFFFF, $l4, $l7);
$t278 = $l3 + 8; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$t279 = $l3 + 12; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
C3499::f3499(($l3 + 488) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t278)[1], unpack('V', $__astroCompiler_M, $t279)[1]);
$t280 = C7187::f7187($l4, $l7, 1140410, 2);
$t281 = $t280;
if ($t281) { continue 1; }
C4834::f4834(($l3 + 488) & 0xFFFFFFFF, 10);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t282 = $l3 + 272; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$l4 = unpack('V', $__astroCompiler_M, $t282)[1];
$t283 = ($l4 === 0);
if ($t283) { break 1; }
$t284 = ((__s32($l13) < __s32(0))) ? ($l13 ^ 2147483648) : 3;
if ($t284 === 0) { break 2; } elseif ($t284 === 1) { break 2; } elseif ($t284 === 2) { break 4; } elseif ($t284 === 3) { break 8; } elseif ($t284 === 4) { break 3; } else { break 2; }
} while (false);
C292::f292(($l3 + 264) & 0xFFFFFFFF);
break 8;
} while (false);
C11753::f11753(1140428, 40, 1140468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t285 = $l3 + 268; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$l11 = unpack('V', $__astroCompiler_M, $t285)[1];
$t286 = $l3 + 264; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$l7 = unpack('V', $__astroCompiler_M, $t286)[1];
break 7;
} while (false);
C4830::f4830($l1);
$t287 = $l1 + 398; $t288 = 0; if ($t287 < 0 || $t287 + 1 > $__astroCompiler_N) __oob($t287);
$__astroCompiler_M[$t287] = chr($t288 & 255);
$t289 = $l3 + 272; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l7 = unpack('V', $__astroCompiler_M, $t289)[1];
$t290 = $l3 + 268; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$l4 = unpack('V', $__astroCompiler_M, $t290)[1];
$t291 = $l3 + 264; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$t292 = $l3 + 496; $t293 = unpack('V', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$__astroCompiler_M[$t292] = chr($t293 & 255); $__astroCompiler_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroCompiler_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroCompiler_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l3 + 492; $t295 = $l4; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
$t296 = $l3 + 488; $t297 = $l4; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$l7 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$t298 = $l3 + 500; $t299 = ($l4 + $l7) & 0xFFFFFFFF; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$__astroCompiler_M[$t298] = chr($t299 & 255); $__astroCompiler_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroCompiler_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroCompiler_M[$t298 + 3] = chr(($t299 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t300 = ($l7 === 0);
if ($t300) { break 2; }
$l11 = ($l4 + 16) & 0xFFFFFFFF;
$t301 = $l3 + 492; $t302 = $l11; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$__astroCompiler_M[$t301] = chr($t302 & 255); $__astroCompiler_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroCompiler_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroCompiler_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$t303 = $l4 + 13; if ($t303 < 0 || $t303 + 1 > $__astroCompiler_N) __oob($t303);
$l12 = ord($__astroCompiler_M[$t303]);
$t304 = ($l12 === 2);
if ($t304) { break 2; }
$t305 = $l4 + 14; if ($t305 < 0 || $t305 + 2 > $__astroCompiler_N) __oob($t305);
$t306 = $l3 + 342; $t307 = (ord($__astroCompiler_M[$t305]) | (ord($__astroCompiler_M[$t305 + 1]) << 8)); if ($t306 < 0 || $t306 + 2 > $__astroCompiler_N) __oob($t306);
$__astroCompiler_M[$t306] = chr($t307 & 255); $__astroCompiler_M[$t306 + 1] = chr(($t307 >> 8) & 255);
$t308 = $l3 + 341; $t309 = $l12; if ($t308 < 0 || $t308 + 1 > $__astroCompiler_N) __oob($t308);
$__astroCompiler_M[$t308] = chr($t309 & 255);
$t310 = $l4 + 5; if ($t310 < 0 || $t310 + 8 > $__astroCompiler_N) __oob($t310);
$t311 = $l3 + 333; $t312 = unpack('P', $__astroCompiler_M, $t310)[1]; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
__st64($__astroCompiler_M, $t311, $t312);
$t313 = $l4; if ($t313 < 0 || $t313 + 8 > $__astroCompiler_N) __oob($t313);
$t314 = $l3 + 328; $t315 = unpack('P', $__astroCompiler_M, $t313)[1]; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
__st64($__astroCompiler_M, $t314, $t315);
C4828::f4828($l1, ($l3 + 328) & 0xFFFFFFFF);
C4830::f4830($l1);
$l7 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l4 = $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4859::f4859(($l3 + 488) & 0xFFFFFFFF);
break 5;
} while (false);
$t316 = $l3 + 496; if ($t316 < 0 || $t316 + 4 > $__astroCompiler_N) __oob($t316);
$t317 = $l3 + 336; $t318 = unpack('V', $__astroCompiler_M, $t316)[1]; if ($t317 < 0 || $t317 + 4 > $__astroCompiler_N) __oob($t317);
$__astroCompiler_M[$t317] = chr($t318 & 255); $__astroCompiler_M[$t317 + 1] = chr(($t318 >> 8) & 255); $__astroCompiler_M[$t317 + 2] = chr(($t318 >> 16) & 255); $__astroCompiler_M[$t317 + 3] = chr(($t318 >> 24) & 255);
$t319 = $l3 + 488; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
$t320 = $l3 + 328; $t321 = unpack('P', $__astroCompiler_M, $t319)[1]; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
__st64($__astroCompiler_M, $t320, $t321);
C4707::f4707(($l3 + 128) & 0xFFFFFFFF);
$t322 = $l3 + 336; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$t323 = $l3 + 136; $t324 = unpack('V', $__astroCompiler_M, $t322)[1]; if ($t323 < 0 || $t323 + 4 > $__astroCompiler_N) __oob($t323);
$__astroCompiler_M[$t323] = chr($t324 & 255); $__astroCompiler_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroCompiler_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroCompiler_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$t325 = $l3 + 328; if ($t325 < 0 || $t325 + 8 > $__astroCompiler_N) __oob($t325);
$t326 = $l3 + 128; $t327 = unpack('P', $__astroCompiler_M, $t325)[1]; if ($t326 < 0 || $t326 + 8 > $__astroCompiler_N) __oob($t326);
__st64($__astroCompiler_M, $t326, $t327);
} while (false);
$t328 = $l3 + 136; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = $l3 + 336; $t330 = unpack('V', $__astroCompiler_M, $t328)[1]; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$__astroCompiler_M[$t329] = chr($t330 & 255); $__astroCompiler_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroCompiler_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroCompiler_M[$t329 + 3] = chr(($t330 >> 24) & 255);
$t331 = $l3 + 128; if ($t331 < 0 || $t331 + 8 > $__astroCompiler_N) __oob($t331);
$t332 = $l3 + 328; $t333 = unpack('P', $__astroCompiler_M, $t331)[1]; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
__st64($__astroCompiler_M, $t332, $t333);
$t334 = C4860::f4860(($l3 + 160) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF);
$t335 = $t334;
if ($t335) { continue 1; }
$t336 = $l11 + 8; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
$t337 = $l3 + 336; $t338 = unpack('P', $__astroCompiler_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
__st64($__astroCompiler_M, $t337, $t338);
$t339 = $l11; if ($t339 < 0 || $t339 + 8 > $__astroCompiler_N) __oob($t339);
$t340 = $l3 + 328; $t341 = unpack('P', $__astroCompiler_M, $t339)[1]; if ($t340 < 0 || $t340 + 8 > $__astroCompiler_N) __oob($t340);
__st64($__astroCompiler_M, $t340, $t341);
C4853::f4853(($l3 + 264) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11742::f11742(($l3 + 328) & 0xFFFFFFFF, $l16);
C4830::f4830($l1);
C5201::f5201($l5, 1140484, 39);
$t342 = $l3 + 332; if ($t342 < 0 || $t342 + 4 > $__astroCompiler_N) __oob($t342);
$t343 = $l3 + 336; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
C5201::f5201($l5, unpack('V', $__astroCompiler_M, $t342)[1], unpack('V', $__astroCompiler_M, $t343)[1]);
C5201::f5201($l5, 1140523, 3);
$t344 = $l3 + 272; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$l4 = unpack('V', $__astroCompiler_M, $t344)[1];
$t345 = $l3 + 268; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
$l11 = unpack('V', $__astroCompiler_M, $t345)[1];
$t346 = $l3 + 264; if ($t346 < 0 || $t346 + 4 > $__astroCompiler_N) __oob($t346);
$l7 = unpack('V', $__astroCompiler_M, $t346)[1];
C20::f20(($l3 + 328) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 4;
$l7 = 0;
$l4 = 0;
} while (false);
C4861::f4861(($l3 + 160) & 0xFFFFFFFF);
} while (false);
$t347 = $l5 + 8; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$t348 = $l3 + 136; $t349 = unpack('V', $__astroCompiler_M, $t347)[1]; if ($t348 < 0 || $t348 + 4 > $__astroCompiler_N) __oob($t348);
$__astroCompiler_M[$t348] = chr($t349 & 255); $__astroCompiler_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroCompiler_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroCompiler_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$t350 = $l5; if ($t350 < 0 || $t350 + 8 > $__astroCompiler_N) __oob($t350);
$t351 = $l3 + 128; $t352 = unpack('P', $__astroCompiler_M, $t350)[1]; if ($t351 < 0 || $t351 + 8 > $__astroCompiler_N) __oob($t351);
__st64($__astroCompiler_M, $t351, $t352);
do {
do {
$t353 = $l1; if ($t353 < 0 || $t353 + 4 > $__astroCompiler_N) __oob($t353);
$l12 = unpack('V', $__astroCompiler_M, $t353)[1];
$t354 = ($l12 === 2);
if ($t354) { break 1; }
$t355 = $l3 + 328; $t356 = $l12; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$__astroCompiler_M[$t355] = chr($t356 & 255); $__astroCompiler_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroCompiler_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroCompiler_M[$t355 + 3] = chr(($t356 >> 24) & 255);
__copy($__astroCompiler_M, ((($l3 + 328) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, 128);
$t357 = $l1 + 156; if ($t357 < 0 || $t357 + 4 > $__astroCompiler_N) __oob($t357);
$t358 = $l3 + 484; $t359 = unpack('V', $__astroCompiler_M, $t357)[1]; if ($t358 < 0 || $t358 + 4 > $__astroCompiler_N) __oob($t358);
$__astroCompiler_M[$t358] = chr($t359 & 255); $__astroCompiler_M[$t358 + 1] = chr(($t359 >> 8) & 255); $__astroCompiler_M[$t358 + 2] = chr(($t359 >> 16) & 255); $__astroCompiler_M[$t358 + 3] = chr(($t359 >> 24) & 255);
$t360 = $l1 + 148; if ($t360 < 0 || $t360 + 8 > $__astroCompiler_N) __oob($t360);
$t361 = $l3 + 476; $t362 = unpack('P', $__astroCompiler_M, $t360)[1]; if ($t361 < 0 || $t361 + 8 > $__astroCompiler_N) __oob($t361);
__st64($__astroCompiler_M, $t361, $t362);
$t363 = $l1 + 140; if ($t363 < 0 || $t363 + 8 > $__astroCompiler_N) __oob($t363);
$t364 = $l3 + 468; $t365 = unpack('P', $__astroCompiler_M, $t363)[1]; if ($t364 < 0 || $t364 + 8 > $__astroCompiler_N) __oob($t364);
__st64($__astroCompiler_M, $t364, $t365);
$t366 = $l1 + 132; if ($t366 < 0 || $t366 + 8 > $__astroCompiler_N) __oob($t366);
$t367 = $l3 + 460; $t368 = unpack('P', $__astroCompiler_M, $t366)[1]; if ($t367 < 0 || $t367 + 8 > $__astroCompiler_N) __oob($t367);
__st64($__astroCompiler_M, $t367, $t368);
__copy($__astroCompiler_M, ($l3 + 488) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF, 100);
C5111::f5111(($l3 + 160) & 0xFFFFFFFF, ($l3 + 488) & 0xFFFFFFFF);
C4720::f4720(($l3 + 336) & 0xFFFFFFFF);
break 2;
} while (false);
$t369 = $l3 + 160; $t370 = 4294967295; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
} while (false);
$t371 = $l3 + 136; if ($t371 < 0 || $t371 + 4 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 8; $t373 = unpack('V', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 4 > $__astroCompiler_N) __oob($t372);
$__astroCompiler_M[$t372] = chr($t373 & 255); $__astroCompiler_M[$t372 + 1] = chr(($t373 >> 8) & 255); $__astroCompiler_M[$t372 + 2] = chr(($t373 >> 16) & 255); $__astroCompiler_M[$t372 + 3] = chr(($t373 >> 24) & 255);
$t374 = $l3 + 128; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
__copy($__astroCompiler_M, ($l0 + 24) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF, 100);
$t377 = $l0 + 20; $t378 = $l4; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$__astroCompiler_M[$t377] = chr($t378 & 255); $__astroCompiler_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroCompiler_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroCompiler_M[$t377 + 3] = chr(($t378 >> 24) & 255);
$t379 = $l0 + 16; $t380 = $l11; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
$__astroCompiler_M[$t379] = chr($t380 & 255); $__astroCompiler_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroCompiler_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroCompiler_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = $l0 + 12; $t382 = $l7; if ($t381 < 0 || $t381 + 4 > $__astroCompiler_N) __oob($t381);
$__astroCompiler_M[$t381] = chr($t382 & 255); $__astroCompiler_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroCompiler_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroCompiler_M[$t381 + 3] = chr(($t382 >> 24) & 255);
C4724::f4724($l8);
C4717::f4717(($l1 + 220) & 0xFFFFFFFF);
C4715::f4715(($l1 + 304) & 0xFFFFFFFF);
C1530::f1530(($l1 + 316) & 0xFFFFFFFF);
C1530::f1530(($l1 + 328) & 0xFFFFFFFF);
C4844::f4844(($l1 + 340) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 592) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
